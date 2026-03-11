<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate;

class UserManager extends Component
{
    use WithPagination;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|integer|exists:roles,id')]
    public int $role_id = 0;

    #[Validate('required|string|min:8|confirmed')]
    public string $password = '';

    public string $password_confirmation = '';

    public bool $isEdit = false;
    public ?int $editingUserId = null;
    public bool $showForm = false;

    public function mount(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'recepcion']), 403);
    }

    public function render()
    {
        $userQuery = User::with('role')->orderBy('name');
        $rolesQuery = Role::orderBy('id');

        if (auth()->user()?->role === 'recepcion') {
            $conductorRoleIds = $this->conductorRoleIds();
            if (empty($conductorRoleIds)) {
                $userQuery->whereRaw('1=0');
                $rolesQuery->whereRaw('1=0');
            } else {
                $userQuery->whereIn('role_id', $conductorRoleIds);
                $rolesQuery->whereIn('id', $conductorRoleIds);
            }
        }

        $users = $userQuery->paginate(10);
        $roles = $rolesQuery->get();

        return view('livewire.user-manager', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function save()
    {
        if (!$this->canAssignRole($this->role_id)) {
            $this->addError('role_id', 'No tiene permiso para asignar este rol.');
            return;
        }

        if ($this->isEdit && $this->editingUserId) {
            $user = User::find($this->editingUserId);
            if ($user) {
                if (!$this->canManageUser($user)) {
                    session()->flash('error', 'No tiene permiso para editar este usuario.');
                    return;
                }

                $this->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $user->id,
                    'role_id' => 'required|integer|exists:roles,id',
                    'password' => 'nullable|string|min:8|confirmed',
                ]);
                $update = [
                    'name' => $this->name,
                    'email' => $this->email,
                    'role_id' => $this->role_id,
                ];
                if ($this->password !== '') {
                    $update['password'] = Hash::make($this->password);
                }
                $user->update($update);
                session()->flash('message', 'Usuario actualizado correctamente.');
            }
        } else {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'role_id' => 'required|integer|exists:roles,id',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role_id' => $this->role_id,
                'password' => Hash::make($this->password),
            ]);
            session()->flash('message', 'Usuario creado correctamente.');

            $roleName = strtolower((string) Role::query()->whereKey($user->role_id)->value('nombre'));
            if (in_array($roleName, ['conductor', 'driver'])) {
                return $this->redirectRoute('livewire.drivers', [
                    'create_driver' => 1,
                    'user_id' => $user->id,
                    'nombre' => $user->name,
                    'email' => $user->email,
                ]);
            }
        }

        $this->resetForm();
    }

    public function edit(User $user)
    {
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'No tiene permiso para editar este usuario.');
            return;
        }

        $this->showForm = true;
        $this->isEdit = true;
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_id = (int) ($user->role_id ?? 0);
        $this->password = '';
        $this->password_confirmation = '';
    }

    public function delete(User $user)
    {
        if (!$this->canManageUser($user)) {
            session()->flash('error', 'No tiene permiso para eliminar este usuario.');
            return;
        }

        $user->delete();
        session()->flash('message', 'Usuario eliminado correctamente.');
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->role_id = 0;
        $this->password = '';
        $this->password_confirmation = '';
        $this->isEdit = false;
        $this->editingUserId = null;
        $this->showForm = false;
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function cancelForm()
    {
        $this->resetForm();
    }

    private function conductorRoleIds(): array
    {
        return Role::query()
            ->whereIn('nombre', ['conductor', 'driver'])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->toArray();
    }

    private function canAssignRole(int $roleId): bool
    {
        if (auth()->user()?->role !== 'recepcion') {
            return true;
        }

        return in_array($roleId, $this->conductorRoleIds(), true);
    }

    private function canManageUser(User $user): bool
    {
        if (auth()->user()?->role !== 'recepcion') {
            return true;
        }

        return in_array((int) $user->role_id, $this->conductorRoleIds(), true);
    }
}
