<?php

namespace App\Livewire;

use App\Models\MaintenanceAlert;
use App\Models\MaintenanceWorkOrder;
use App\Models\VehicleAssignment;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceAlertManager extends Component
{
    use WithPagination;

    public string $filterTipo = '';
    public string $filterEstado = 'activa';

    public function mount(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'recepcion', 'conductor']), 403);
    }

    public function render()
    {
        $query = MaintenanceAlert::query()
            ->with(['vehicle', 'maintenanceType', 'maintenanceAppointment', 'workOrder'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $query = $this->applyVisibilityScope($query);

        if ($this->filterTipo !== '') {
            $query->where('tipo', $this->filterTipo);
        }

        if ($this->filterEstado === 'activa') {
            $query->where('status', MaintenanceAlert::STATUS_ACTIVE);
        } elseif ($this->filterEstado === 'resuelta') {
            $query->where('status', MaintenanceAlert::STATUS_RESOLVED);
        } elseif ($this->filterEstado === 'omitida') {
            $query->where('status', MaintenanceAlert::STATUS_OMITTED);
        }

        $pendingCountQuery = MaintenanceAlert::query();
        $pendingCountQuery = $this->applyVisibilityScope($pendingCountQuery);
        $pendingCount = $pendingCountQuery->where('status', MaintenanceAlert::STATUS_ACTIVE)->count();

        $responseHoursQuery = MaintenanceAlert::query()
            ->whereNotNull('ot_id')
            ->where('status', '!=', MaintenanceAlert::STATUS_OMITTED)
            ->with(['workOrder:id,fecha_solicitud,created_at']);

        $responseHoursQuery = $this->applyVisibilityScope($responseHoursQuery);

        $responseHours = $responseHoursQuery
            ->get()
            ->map(function (MaintenanceAlert $alert) {
                $createdAt = $alert->created_at;
                $otAt = $alert->workOrder?->fecha_solicitud ?? $alert->workOrder?->created_at;
                if (!$createdAt || !$otAt || $otAt->lt($createdAt)) {
                    return null;
                }

                return $createdAt->diffInMinutes($otAt) / 60;
            })
            ->filter()
            ->values();

        $avgResponseHours = $responseHours->isNotEmpty()
            ? round((float) $responseHours->avg(), 2)
            : null;

        return view('livewire.maintenance-alert-manager', [
            'alerts' => $query->paginate(12),
            'pendingCount' => $pendingCount,
            'avgResponseHours' => $avgResponseHours,
        ]);
    }

    public function updatedFilterTipo(): void
    {
        $this->resetPage();
    }

    public function updatedFilterEstado(): void
    {
        $this->resetPage();
    }

    public function markAsRead(int $alertId): void
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert) {
            return;
        }

        if (!$this->canAccessAlert($alert)) {
            return;
        }

        if ($alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
            session()->flash('error', 'Solo puede marcar como leida una alerta activa.');
            return;
        }

        $alert->update(['leida' => true]);
        session()->flash('message', 'Alerta marcada como leida.');
    }

    public function markAsUnread(int $alertId): void
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert) {
            return;
        }

        if (!$this->canAccessAlert($alert)) {
            return;
        }

        if ($alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
            session()->flash('error', 'Solo puede marcar como pendiente una alerta activa.');
            return;
        }

        $alert->update(['leida' => false]);
        session()->flash('message', 'Alerta marcada como pendiente.');
    }

    public function markAllAsRead(): void
    {
        $query = MaintenanceAlert::query()
            ->where('status', MaintenanceAlert::STATUS_ACTIVE)
            ->where('leida', false);

        if (auth()->user()?->role === 'conductor') {
            $driverId = (int) (auth()->user()?->resolvedDriver()?->id ?? 0);
            $vehicleIds = VehicleAssignment::query()
                ->where('driver_id', $driverId)
                ->pluck('vehicle_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->toArray();

            if (empty($vehicleIds)) {
                session()->flash('error', 'No tiene vehiculos asignados.');
                return;
            }

            $query->whereIn('vehicle_id', $vehicleIds);
        }

        $query->update(['leida' => true]);
        session()->flash('message', 'Alertas pendientes marcadas como leidas.');
    }

    public function registerMaintenance(int $alertId)
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert) {
            return;
        }

        if (!$this->canAccessAlert($alert)) {
            return;
        }

        if (auth()->user()?->role === 'conductor') {
            session()->flash('error', 'No tiene permiso para registrar mantenimientos.');
            return;
        }

        if ($alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
            session()->flash('error', 'Solo se puede registrar mantenimiento desde alertas activas.');
            return;
        }

        $this->ensureWorkOrderForAlert($alert);

        return redirect()->route('livewire.maintenance-logs', [
            'from_alert_id' => $alert->id,
        ]);
    }

    public function createWorkOrder(int $alertId): void
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert) {
            return;
        }

        if (!$this->canAccessAlert($alert)) {
            return;
        }

        if (auth()->user()?->role === 'conductor') {
            session()->flash('error', 'No tiene permiso para crear OTs.');
            return;
        }

        if ($alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
            session()->flash('error', 'Solo se puede crear OT desde alertas activas.');
            return;
        }

        $workOrder = $this->ensureWorkOrderForAlert($alert);
        if (!$workOrder) {
            session()->flash('error', 'No se pudo crear la OT.');
            return;
        }

        session()->flash('message', 'OT ' . $workOrder->codigo . ' creada y vinculada a la alerta.');
    }

    public function resolveAlert(int $alertId): void
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert || !$this->canAccessAlert($alert)) {
            return;
        }

        if (auth()->user()?->role === 'conductor') {
            session()->flash('error', 'No tiene permiso para resolver alertas.');
            return;
        }

        $alert->update([
            'status' => MaintenanceAlert::STATUS_RESOLVED,
            'leida' => true,
            'fecha_resolucion' => now(),
            'usuario_id' => auth()->id(),
        ]);

        session()->flash('message', 'Alerta resuelta.');
    }

    public function omitAlert(int $alertId): void
    {
        $alert = MaintenanceAlert::find($alertId);
        if (!$alert || !$this->canAccessAlert($alert)) {
            return;
        }

        if (auth()->user()?->role === 'conductor') {
            session()->flash('error', 'No tiene permiso para omitir alertas.');
            return;
        }

        $alert->update([
            'status' => MaintenanceAlert::STATUS_OMITTED,
            'leida' => true,
            'fecha_resolucion' => now(),
            'usuario_id' => auth()->id(),
        ]);

        session()->flash('message', 'Alerta marcada como omitida.');
    }

    private function canAccessAlert(MaintenanceAlert $alert): bool
    {
        if (auth()->user()?->role !== 'conductor') {
            return true;
        }

        $driverId = (int) (auth()->user()?->resolvedDriver()?->id ?? 0);
        if (!$driverId) {
            return false;
        }

        return VehicleAssignment::query()
            ->where('driver_id', $driverId)
            ->where('vehicle_id', $alert->vehicle_id)
            ->exists();
    }

    private function applyVisibilityScope($query)
    {
        if (auth()->user()?->role !== 'conductor') {
            return $query;
        }

        $driverId = (int) (auth()->user()?->resolvedDriver()?->id ?? 0);
        if (!$driverId) {
            return $query->whereRaw('1=0');
        }

        $vehicleIds = VehicleAssignment::query()
            ->where('driver_id', $driverId)
            ->pluck('vehicle_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (empty($vehicleIds)) {
            return $query->whereRaw('1=0');
        }

        return $query->whereIn('vehicle_id', $vehicleIds);
    }

    private function ensureWorkOrderForAlert(MaintenanceAlert $alert): ?MaintenanceWorkOrder
    {
        if ($alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
            return null;
        }

        if ($alert->ot_id) {
            return MaintenanceWorkOrder::find((int) $alert->ot_id);
        }

        $workOrder = MaintenanceWorkOrder::create([
            'codigo' => 'OT-PENDIENTE',
            'vehicle_id' => (int) $alert->vehicle_id,
            'maintenance_type_id' => $alert->maintenance_type_id,
            'status' => MaintenanceWorkOrder::STATUS_PENDING,
            'descripcion' => (string) ($alert->mensaje ?? 'OT generada desde alerta de mantenimiento.'),
            'fecha_solicitud' => now(),
            'created_by_user_id' => auth()->id(),
        ]);

        $workOrder->update(['codigo' => 'OT-' . now()->format('Ymd') . '-' . str_pad((string) $workOrder->id, 5, '0', STR_PAD_LEFT)]);

        $alert->update([
            'ot_id' => (int) $workOrder->id,
            'status' => MaintenanceAlert::STATUS_ACTIVE,
            'leida' => false,
            'fecha_resolucion' => null,
            'usuario_id' => null,
        ]);

        return $workOrder;
    }
}
