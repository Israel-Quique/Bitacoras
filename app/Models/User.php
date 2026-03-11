<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Driver;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        // ahora se asigna mediante relación a roles
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación con el conductor del usuario
     */
    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    /**
     * Resolve conductor profile for the logged user.
     * 1) Primary link: drivers.user_id = users.id
     * 2) Fallback: drivers.email = users.email when user_id is null
     *    and persist the link for next requests.
     */
    public function resolvedDriver(): ?Driver
    {
        $driver = $this->driver()->first();
        if ($driver) {
            return $driver;
        }

        if (!$this->email) {
            return null;
        }

        $driver = Driver::query()
            ->where(function ($q) {
                $q->where('user_id', $this->id)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('user_id')
                            ->where('email', $this->email);
                    });
            })
            ->first();

        if ($driver && !$driver->user_id) {
            $driver->user_id = $this->id;
            $driver->save();
        }

        return $driver;
    }

    /**
     * Role relationship
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Legacy-friendly accessor so old code using `$user->role` keeps working.
     */
    public function getRoleAttribute(): ?string
    {
        $role = $this->role()->first();
        return $role?->nombre ?? null;
    }

    /**
     * Convenience helpers for permissions
     */
    public function hasRole(string $name): bool
    {
        return $this->role?->nombre === $name;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
}
