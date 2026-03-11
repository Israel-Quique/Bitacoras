<?php

namespace App\Livewire;

use App\Models\MaintenanceAlert;
use App\Models\MaintenanceType;
use App\Models\MaintenanceWorkOrder;
use App\Models\Vehicle;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceWorkOrderManager extends Component
{
    use WithPagination;

    public bool $showForm = false;
    public string $filterStatus = '';

    #[Validate('required|integer|exists:vehicles,id')]
    public ?int $vehicle_id = null;

    #[Validate('nullable|integer|exists:maintenance_types,id')]
    public ?int $maintenance_type_id = null;

    #[Validate('nullable|integer|exists:maintenance_alerts,id')]
    public ?int $alert_id = null;

    #[Validate('nullable|string|max:1000')]
    public string $descripcion = '';

    #[Validate('nullable|numeric|min:0')]
    public ?float $costo_estimado = null;

    public function mount(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'recepcion']), 403);
    }

    public function render()
    {
        $query = MaintenanceWorkOrder::query()
            ->with(['vehicle:id,placa', 'maintenanceType:id,nombre', 'createdBy:id,name'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (trim($this->filterStatus) !== '') {
            $query->where('status', $this->filterStatus);
        }

        $workOrders = $query->paginate(12);

        $vehicles = Vehicle::query()
            ->where('activo', true)
            ->orderBy('placa')
            ->get(['id', 'placa']);

        $types = MaintenanceType::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $activeAlerts = MaintenanceAlert::query()
            ->with(['vehicle:id,placa', 'maintenanceType:id,nombre'])
            ->where('status', MaintenanceAlert::STATUS_ACTIVE)
            ->whereNull('ot_id')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('livewire.maintenance-work-order-manager', [
            'workOrders' => $workOrders,
            'vehicles' => $vehicles,
            'types' => $types,
            'activeAlerts' => $activeAlerts,
            'statuses' => [
                MaintenanceWorkOrder::STATUS_PENDING,
                MaintenanceWorkOrder::STATUS_APPROVED,
                MaintenanceWorkOrder::STATUS_IN_PROGRESS,
                MaintenanceWorkOrder::STATUS_COMPLETED,
                MaintenanceWorkOrder::STATUS_CLOSED,
            ],
        ]);
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->alert_id) {
            $alert = MaintenanceAlert::query()
                ->with(['maintenanceAppointment:id,tipo_mantenimiento_id'])
                ->find($this->alert_id);
            if (!$alert || $alert->status !== MaintenanceAlert::STATUS_ACTIVE) {
                $this->addError('alert_id', 'La alerta seleccionada no esta activa.');
                return;
            }

            if ((int) $alert->vehicle_id !== (int) $this->vehicle_id) {
                $this->addError('vehicle_id', 'El vehiculo no coincide con la alerta seleccionada.');
                return;
            }

            $alertTypeId = $alert->maintenance_type_id
                ? (int) $alert->maintenance_type_id
                : ($alert->maintenanceAppointment?->tipo_mantenimiento_id ? (int) $alert->maintenanceAppointment->tipo_mantenimiento_id : null);
            $selectedTypeId = $this->maintenance_type_id ? (int) $this->maintenance_type_id : null;
            if ($alertTypeId !== $selectedTypeId) {
                $this->addError('maintenance_type_id', 'El tipo de mantenimiento no coincide con la alerta seleccionada.');
                return;
            }
        }

        $order = MaintenanceWorkOrder::create([
            'codigo' => 'OT-PENDIENTE',
            'vehicle_id' => (int) $this->vehicle_id,
            'maintenance_type_id' => $this->maintenance_type_id,
            'status' => MaintenanceWorkOrder::STATUS_PENDING,
            'descripcion' => trim($this->descripcion) !== '' ? $this->descripcion : null,
            'costo_estimado' => $this->costo_estimado,
            'fecha_solicitud' => now(),
            'created_by_user_id' => auth()->id(),
        ]);

        $order->update(['codigo' => 'OT-' . now()->format('Ymd') . '-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)]);

        if ($this->alert_id) {
            MaintenanceAlert::query()
                ->whereKey((int) $this->alert_id)
                ->update([
                    'ot_id' => (int) $order->id,
                    'status' => MaintenanceAlert::STATUS_ACTIVE,
                    'leida' => false,
                    'fecha_resolucion' => null,
                    'usuario_id' => null,
                ]);
        }

        session()->flash('message', 'OT creada correctamente: ' . $order->codigo);
        $this->resetForm();
    }

    public function approve(int $id): void
    {
        $this->applyStatusTransition($id, MaintenanceWorkOrder::STATUS_APPROVED);
    }

    public function start(int $id): void
    {
        $this->applyStatusTransition($id, MaintenanceWorkOrder::STATUS_IN_PROGRESS);
    }

    public function complete(int $id): void
    {
        $this->applyStatusTransition($id, MaintenanceWorkOrder::STATUS_COMPLETED);
    }

    public function close(int $id): void
    {
        $this->applyStatusTransition($id, MaintenanceWorkOrder::STATUS_CLOSED);
    }

    public function resetForm(): void
    {
        $this->vehicle_id = null;
        $this->maintenance_type_id = null;
        $this->alert_id = null;
        $this->descripcion = '';
        $this->costo_estimado = null;
        $this->showForm = false;
        $this->resetValidation();
        $this->resetPage();
    }

    private function applyStatusTransition(int $id, string $toStatus): void
    {
        $order = MaintenanceWorkOrder::find($id);
        if (!$order) {
            return;
        }

        if (!$order->canTransitionTo($toStatus)) {
            session()->flash('error', 'Transicion no valida para la OT ' . $order->codigo . '.');
            return;
        }

        $updates = ['status' => $toStatus];
        if ($toStatus === MaintenanceWorkOrder::STATUS_APPROVED) {
            $updates['fecha_aprobacion'] = now();
            $updates['approved_by_user_id'] = auth()->id();
        } elseif ($toStatus === MaintenanceWorkOrder::STATUS_IN_PROGRESS) {
            $updates['fecha_inicio'] = now();
        } elseif ($toStatus === MaintenanceWorkOrder::STATUS_COMPLETED) {
            $updates['fecha_completado'] = now();
        } elseif ($toStatus === MaintenanceWorkOrder::STATUS_CLOSED) {
            $updates['fecha_cierre'] = now();
            $updates['closed_by_user_id'] = auth()->id();
        }

        $order->update($updates);

        if ($toStatus === MaintenanceWorkOrder::STATUS_CLOSED) {
            MaintenanceAlert::query()
                ->where('ot_id', (int) $order->id)
                ->where('status', MaintenanceAlert::STATUS_ACTIVE)
                ->update([
                    'status' => MaintenanceAlert::STATUS_RESOLVED,
                    'leida' => true,
                    'fecha_resolucion' => now(),
                    'usuario_id' => auth()->id(),
                ]);
        }

        session()->flash('message', 'OT ' . $order->codigo . ' actualizada a "' . $toStatus . '".');
    }
}
