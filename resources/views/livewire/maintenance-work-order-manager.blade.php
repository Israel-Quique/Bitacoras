<div>
    <div class="page-title mb-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">
            <i class="fas fa-file-signature me-2 text-primary"></i>Ordenes de Trabajo (OT)
        </h1>
        @if(!$showForm)
            <button type="button" wire:click="create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nueva OT
            </button>
        @endif
    </div>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($showForm)
        <div class="card shadow-sm mb-4">
            <div class="card-header">Crear Orden de Trabajo</div>
            <div class="card-body">
                <form wire:submit.prevent="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Vehiculo <span class="text-danger">*</span></label>
                            <select wire:model="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                                <option value="">Seleccionar</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->placa }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Tipo de mantenimiento</label>
                            <select wire:model="maintenance_type_id" class="form-select @error('maintenance_type_id') is-invalid @enderror">
                                <option value="">Sin tipo</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->nombre }}</option>
                                @endforeach
                            </select>
                            @error('maintenance_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Alerta origen (opcional)</label>
                            <select wire:model="alert_id" class="form-select @error('alert_id') is-invalid @enderror">
                                <option value="">Sin alerta</option>
                                @foreach($activeAlerts as $alert)
                                    <option value="{{ $alert->id }}">
                                        #{{ $alert->id }} - {{ $alert->vehicle?->placa ?? 'N/A' }} - {{ $alert->maintenanceType?->nombre ?? $alert->tipo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('alert_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Costo estimado</label>
                            <input type="number" step="0.01" wire:model="costo_estimado" class="form-control @error('costo_estimado') is-invalid @enderror">
                            @error('costo_estimado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Descripcion</label>
                            <textarea wire:model="descripcion" rows="2" class="form-control @error('descripcion') is-invalid @enderror"></textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Guardar OT</button>
                        <button type="button" wire:click="resetForm" class="btn btn-secondary">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold">Filtrar por estado</label>
                    <select wire:model.live="filterStatus" class="form-select">
                        <option value="">Todos</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($workOrders->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Codigo</th>
                                <th>Vehiculo</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Fecha Solicitud</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($workOrders as $order)
                                <tr>
                                    <td>{{ $order->codigo }}</td>
                                    <td>{{ $order->vehicle?->placa ?? 'N/A' }}</td>
                                    <td>{{ $order->maintenanceType?->nombre ?? '-' }}</td>
                                    <td><span class="badge bg-primary">{{ $order->status }}</span></td>
                                    <td>{{ optional($order->fecha_solicitud ?? $order->created_at)->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">
                                        @if($order->status === 'Pendiente')
                                            <button wire:click="approve({{ $order->id }})" class="btn btn-sm btn-outline-info">Aprobar</button>
                                        @elseif($order->status === 'Aprobado')
                                            <button wire:click="start({{ $order->id }})" class="btn btn-sm btn-outline-primary">Iniciar</button>
                                        @elseif($order->status === 'En proceso')
                                            <button wire:click="complete({{ $order->id }})" class="btn btn-sm btn-outline-warning">Completar</button>
                                        @elseif($order->status === 'Completado')
                                            <button wire:click="close({{ $order->id }})" class="btn btn-sm btn-outline-success">Cerrar</button>
                                        @else
                                            <span class="text-muted">Sin acciones</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-file-signature fa-3x mb-3 opacity-25"></i>
                    <h5>Sin ordenes de trabajo</h5>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        {{ $workOrders->links() }}
    </div>
</div>

