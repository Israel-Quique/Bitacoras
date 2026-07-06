<div>
    <style>
        [x-cloak] { display: none !important; }
        #qr-reader-modal video { filter: contrast(1.15) brightness(1.08); }
        .fuel-table { min-width: 1700px; }
        .fuel-table th, .fuel-table td { white-space: nowrap; }
        .fuel-tables-shell { margin-left: -120px; margin-right: -120px; }
        #location-map { height: 360px; border-radius: 8px; }
        #locationPickerModal .modal-dialog { max-width: 900px; }
        #bitacora-view-map { height: 420px; border-radius: 8px; }
        #bitacoraMapModal .modal-dialog { max-width: 980px; }
        .bitacora-style {
            border: 1px solid #cfd6de;
        }
        .bitacora-style th,
        .bitacora-style td {
            border: 1px solid #dee3e8 !important;
            font-size: 12px;
            vertical-align: middle;
        }
        .bitacora-style thead th {
            background: #f3f5f7 !important;
            color: #374151;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .02em;
        }
        .bitacora-style .subhead th {
            background: #f8f9fb !important;
            font-size: 10px;
        }
        .bitacora-cell-note {
            font-size: 11px;
            color: #5f6770;
        }
        @media (max-width: 992px) {
            .fuel-tables-shell { margin-left: 0; margin-right: 0; }
        }
    </style>

    <div class="page-title mb-4 d-flex justify-content-between align-items-center gap-2">
        <h1 class="h3 mb-0">
            <i class="fas fa-gas-pump me-2 text-primary"></i>Gestion de Combustible y Bitacora
        </h1>
        @if (!$showForm)
            <div class="d-flex flex-wrap gap-2">
                <button type="button" wire:click="openFuelForm" class="btn btn-primary">
                    <i class="fas fa-receipt me-2"></i>Vale de combustible
                </button>
                <button type="button" wire:click="openBitacoraForm" class="btn btn-outline-primary">
                    <i class="fas fa-book me-2"></i>Registro de bitacora
                </button>
            </div>
        @endif
    </div>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (!$showForm)
        <div class="d-flex flex-wrap gap-2 mb-3 justify-content-between align-items-center">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" wire:click="setTableView('fuel')" class="btn {{ $tableView === 'fuel' ? 'btn-primary' : 'btn-outline-primary' }}">Vales de combustible</button>
                <button type="button" wire:click="setTableView('bitacora')" class="btn {{ $tableView === 'bitacora' ? 'btn-primary' : 'btn-outline-primary' }}">Bitacora</button>
                <button type="button" wire:click="setTableView('combined')" class="btn {{ $tableView === 'combined' ? 'btn-primary' : 'btn-outline-primary' }}">Tablas combinadas</button>
            </div>
            @if(auth()->user()?->role !== 'conductor')
                <div class="d-flex gap-2">
                    <a
                        class="btn btn-outline-dark"
                        href="{{ route('fuel-logs.bitacora.pdf', array_filter([
                            'fecha_desde' => $fecha_desde,
                            'fecha_hasta' => $fecha_hasta,
                            'placa_filtro' => $placa_filtro !== '' ? $placa_filtro : null,
                        ])) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fas fa-print me-2"></i>Imprimir PDF
                    </a>
                    <button
                        type="button"
                        class="btn btn-outline-secondary download-pdf-btn"
                        data-url="{{ route('fuel-logs.bitacora.pdf', array_filter([
                            'fecha_desde' => $fecha_desde,
                            'fecha_hasta' => $fecha_hasta,
                            'placa_filtro' => $placa_filtro !== '' ? $placa_filtro : null,
                            'download' => 1,
                        ])) }}"
                    >
                        <i class="fas fa-file-arrow-down me-2"></i>Descargar PDF
                    </button>
                </div>
            @endif
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold mb-1">Fecha desde</label>
                        <input type="date" wire:model.live="fecha_desde" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold mb-1">Fecha hasta</label>
                        <input type="date" wire:model.live="fecha_hasta" class="form-control">
                    </div>
                    <div class="col-12 col-md-4 d-grid">
                        <button type="button" wire:click="limpiarFiltrosFecha" class="btn btn-outline-secondary">Limpiar filtro de fechas</button>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold mb-1">Filtrar por placa</label>
                        <select wire:model.live="placa_filtro" class="form-select">
                            <option value="">Todas las placas</option>
                            @foreach(collect($vehicles)->values()->unique()->sort()->values() as $placa)
                                <option value="{{ $placa }}">{{ $placa }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-grid">
                        <button type="button" wire:click="aplicarFiltroPlaca" class="btn btn-outline-primary">Filtrar placa</button>
                    </div>
                    <div class="col-12 col-md-3 d-grid">
                        <button type="button" wire:click="limpiarFiltroPlaca" class="btn btn-outline-secondary">Limpiar placa</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($showForm && $formView === 'bitacora')
        <div class="card shadow-sm mb-4">
            <div class="card-header">{{ $isBitacoraEdit ? 'Editar Registro de Bitacora' : 'Nuevo Registro de Bitacora' }}</div>
            <div class="card-body">
                <form wire:submit.prevent="saveBitacora">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold">Vehiculo *</label>
                            <select id="vehicle_id_bitacora" wire:model.live="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                                <option value="">-- Ninguno --</option>
                                @foreach($vehicles as $id => $placa)
                                    <option value="{{ $id }}" data-km-actual="{{ $vehicleKmMap[(int) $id] ?? '' }}">{{ $placa }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold">Conductor *</label>
                            <select wire:model="driver_id" class="form-select @error('driver_id') is-invalid @enderror">
                                <option value="">{{ $vehicle_id && !$driverAssigned ? 'Falta asignar' : '-- Ninguno --' }}</option>
                                @foreach($drivers as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                            @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if($driverAssignmentMessage !== '')
                                <div class="form-text text-warning">{{ $driverAssignmentMessage }}</div>
                            @endif
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Fecha *</label>
                            <input type="datetime-local" wire:model="fecha_emision" class="form-control @error('fecha_emision') is-invalid @enderror">
                            @error('fecha_emision') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Km Salida *</label>
                            <input id="kilometraje_salida_bitacora" type="number" step="0.01" wire:model="kilometraje_salida" class="form-control @error('kilometraje_salida') is-invalid @enderror">
                            @error('kilometraje_salida') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold">Km Llegada</label>
                            <input type="number" step="0.01" wire:model="kilometraje_llegada" class="form-control @error('kilometraje_llegada') is-invalid @enderror">
                            @error('kilometraje_llegada')
                                <div class="invalid-feedback d-block">Corrija este campo: {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold">Recorrido Inicio *</label>
                            <div class="input-group">
                                <input id="recorrido_inicio_bitacora" type="text" wire:model="recorrido_inicio" class="form-control @error('recorrido_inicio') is-invalid @enderror">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary location-picker-btn"
                                    data-target-input="recorrido_inicio_bitacora"
                                    data-target-lat="latitud_inicio_bitacora"
                                    data-target-lng="logitud_inicio_bitacora"
                                >
                                    <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                </button>
                            </div>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <input id="latitud_inicio_bitacora" type="text" wire:model.live="latitud_inicio" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                </div>
                                <div class="col-6">
                                    <input id="logitud_inicio_bitacora" type="text" wire:model.live="logitud_inicio" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                </div>
                            </div>
                            @error('recorrido_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold">Recorrido Destino *</label>
                            <div class="input-group">
                                <input id="recorrido_destino_bitacora" type="text" wire:model="recorrido_destino" class="form-control @error('recorrido_destino') is-invalid @enderror">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary location-picker-btn"
                                    data-target-input="recorrido_destino_bitacora"
                                    data-target-lat="latitud_destino_bitacora"
                                    data-target-lng="logitud_destino_bitacora"
                                >
                                    <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                </button>
                            </div>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <input id="latitud_destino_bitacora" type="text" wire:model.live="latitud_destino" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                </div>
                                <div class="col-6">
                                    <input id="logitud_destino_bitacora" type="text" wire:model.live="logitud_destino" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                </div>
                            </div>
                            @error('recorrido_destino') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>{{ $isBitacoraEdit ? 'Actualizar bitacora' : 'Guardar bitacora' }}</button>
                        <button type="button" wire:click="cancelForm" class="btn btn-secondary">Volver al listado</button>
                    </div>
                </form>
            </div>
        </div>
    @elseif ($showForm)
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">{{ $isEdit ? 'Editar Registro de Combustible' : 'Nuevo Registro de Combustible' }}</div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Vehiculo *</label>
                                    <select id="vehicle_id_fuel" wire:model.live="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror">
                                        <option value="">-- Ninguno --</option>
                                        @foreach($vehicles as $id => $placa)
                                            <option value="{{ $id }}" data-km-actual="{{ $vehicleKmMap[(int) $id] ?? '' }}">{{ $placa }}</option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Conductor *</label>
                                    <select wire:model="driver_id" class="form-select @error('driver_id') is-invalid @enderror">
                                        <option value="">{{ $vehicle_id && !$driverAssigned ? 'Falta asignar' : '-- Ninguno --' }}</option>
                                        @foreach($drivers as $id => $nombre)
                                            <option value="{{ $id }}">{{ $nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if($driverAssignmentMessage !== '')
                                        <div class="form-text text-warning">{{ $driverAssignmentMessage }}</div>
                                    @endif
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Numero de Factura *</label>
                                    <input id="numero_factura" type="text" wire:model="numero_factura" class="form-control bg-light  @error('numero_factura') is-invalid @enderror" readonly>
                                    @error('numero_factura') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Cliente *</label>
                                    <input id="nombre_cliente" type="text" wire:model="nombre_cliente" class="form-control bg-light @error('nombre_cliente') is-invalid @enderror" readonly>
                                    @error('nombre_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Fecha Emision *</label>
                                    <input id="fecha_emision" type="datetime-local" wire:model="fecha_emision" class="form-control bg-light @error('fecha_emision') is-invalid @enderror" readonly>
                                    @error('fecha_emision') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Cantidad *</label>
                                    <input id="galones" type="number" step="0.00001" wire:model.live="galones" class="form-control bg-light @error('galones') is-invalid @enderror" readonly>
                                    @error('galones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Precio por Litro *</label>
                                    <input id="precio_galon" type="number" step="0.01" wire:model.live="precio_galon" class="form-control bg-light @error('precio_galon') is-invalid @enderror" readonly>
                                    @error('precio_galon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Total Calculado</label>
                                    <input id="total_calculado" type="number" step="0.01" wire:model="total_calculado" class="form-control bg-light" readonly>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Razon Social (Gasolinera)</label>
                                    <input id="razon_social_emisor" type="text" wire:model="razon_social_emisor" class="form-control bg-light" readonly>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">NIT Emisor</label>
                                    <input id="nit_emisor" type="text" wire:model="nit_emisor" class="form-control bg-light" readonly>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label fw-bold">Direccion</label>
                                    <input id="direccion_emisor" type="text" wire:model="direccion_emisor" class="form-control bg-light" readonly>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Kilometraje Salida *</label>
                                    <input id="kilometraje_salida_fuel" type="number" step="0.01" wire:model="kilometraje_salida" class="form-control @error('kilometraje_salida') is-invalid @enderror">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Kilometraje Llegada</label>
                                    <input type="number" step="0.01" wire:model="kilometraje_llegada" class="form-control @error('kilometraje_llegada') is-invalid @enderror">
                                    @error('kilometraje_llegada')
                                        <div class="invalid-feedback d-block">Corrija este campo: {{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Recorrido Inicio *</label>
                                    <div class="input-group">
                                        <input id="recorrido_inicio" type="text" wire:model="recorrido_inicio" class="form-control @error('recorrido_inicio') is-invalid @enderror">
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary location-picker-btn"
                                            data-target-input="recorrido_inicio"
                                            data-target-lat="latitud_inicio"
                                            data-target-lng="logitud_inicio"
                                        >
                                            <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                        </button>
                                    </div>
                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <input id="latitud_inicio" type="text" wire:model.live="latitud_inicio" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                        </div>
                                        <div class="col-6">
                                            <input id="logitud_inicio" type="text" wire:model.live="logitud_inicio" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold">Recorrido Destino *</label>
                                    <div class="input-group">
                                        <input id="recorrido_destino" type="text" wire:model="recorrido_destino" class="form-control @error('recorrido_destino') is-invalid @enderror">
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary location-picker-btn"
                                            data-target-input="recorrido_destino"
                                            data-target-lat="latitud_destino"
                                            data-target-lng="logitud_destino"
                                        >
                                            <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                        </button>
                                    </div>
                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <input id="latitud_destino" type="text" wire:model.live="latitud_destino" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                        </div>
                                        <div class="col-6">
                                            <input id="logitud_destino" type="text" wire:model.live="logitud_destino" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>{{ $isEdit ? 'Actualizar' : 'Guardar' }}</button>
                                <button type="button" wire:click="cancelForm" class="btn btn-secondary">Volver al listado</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="fas fa-qrcode me-2"></i>Escaner QR Factura SIAT</h6>
                        <div class="mb-3">
                            <label for="camera-select" class="form-label fw-bold">Camaras disponibles</label>
                            <select id="camera-select" class="form-select form-select-sm">
                                <option value="">Detectando camaras...</option>
                            </select>
                        </div>
                        <div class="mb-3 d-flex flex-wrap gap-2">
                            <button id="activar-camara-btn" type="button" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-camera me-1"></i>Activar camara
                            </button>
                            <button id="seleccionar-imagen-btn" type="button" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-image me-1"></i>Seleccionar imagen
                            </button>
                            <input id="seleccionar-imagen-input" type="file" accept="image/*" class="d-none">
                        </div>
                        <div id="qr-reader-modal" class="w-100 rounded border bg-light" style="min-height: 320px;"></div>
                        <p id="qr-status" class="mt-3 mb-0">Pulsa "Activar camara" o selecciona una imagen.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="fuel-tables-shell">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                @if ($tableView === 'fuel')
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 fuel-table bitacora-style">
                            <thead>
                                <tr>
                                    <th rowspan="2">Fecha</th>
                                    <th colspan="2" class="text-center">Kilometraje</th>
                                    <th rowspan="2" class="text-center">Total recorrido (Km)</th>
                                    <th colspan="2" class="text-center">Recorrido</th>
                                    <th rowspan="2">Abastecimiento de combustible</th>
                                    <th rowspan="2">Vehiculo</th>
                                    <th rowspan="2">Conductor</th>
                                    <th rowspan="2" class="text-center">Acciones</th>
                                </tr>
                                <tr class="subhead">
                                    <th class="text-end">Salida</th>
                                    <th class="text-end">Llegada</th>
                                    <th>Inicio</th>
                                    <th>Destino</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="10" class="bitacora-cell-note">
                                        Formato bitacora | Factura/Ref se muestra dentro de abastecimiento.
                                    </td>
                                </tr>
                                @forelse ($fuelLogs as $log)
                                    <tr>
                                        <td>{{ optional($log->invoice?->fecha_emision)->format('d/m/Y H:i') }}</td>
                                        <td class="text-end">{{ $log->vehicleLog?->kilometraje_salida ?? '-' }}</td>
                                        <td class="text-end">{{ $log->vehicleLog?->kilometraje_llegada ?? '-' }}</td>
                                        <td class="text-end">
                                            @if($log->vehicleLog?->kilometraje_salida !== null && $log->vehicleLog?->kilometraje_llegada !== null)
                                                {{ number_format((float) $log->vehicleLog->kilometraje_llegada - (float) $log->vehicleLog->kilometraje_salida, 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $log->vehicleLog?->recorrido_inicio ?? '-' }}</td>
                                        <td>{{ $log->vehicleLog?->recorrido_destino ?? '-' }}</td>
                                        <td>
                                            <div>{{ number_format((float) ($log->galones ?? 0), 2) }} L</div>
                                            <div class="bitacora-cell-note">Factura: {{ optional($log->invoice)->numero_factura ?? '-' }}</div>
                                            <div class="bitacora-cell-note">Total: BOB{{ number_format((float) $log->total_calculado, 2) }}</div>
                                        </td>
                                        <td>{{ optional($log->vehicle)->placa ?? '-' }}</td>
                                        <td>{{ optional($log->driver)->nombre ?? '-' }}</td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary bitacora-map-view-btn"
                                                title="{{ $log->vehicleLog ? 'Ver recorrido en mapa' : 'Sin bitacora vinculada' }}"
                                                {{ $log->vehicleLog ? '' : 'disabled' }}
                                                data-log-id="{{ $log->vehicleLog?->id ?? $log->id }}"
                                                data-fecha="{{ optional($log->vehicleLog?->fecha ?? $log->invoice?->fecha_emision)->format('d/m/Y') }}"
                                                data-placa="{{ $log->vehicle?->placa ?? '-' }}"
                                                data-conductor="{{ $log->driver?->nombre ?? '-' }}"
                                                data-recorrido-inicio="{{ $log->vehicleLog?->recorrido_inicio ?? '-' }}"
                                                data-recorrido-destino="{{ $log->vehicleLog?->recorrido_destino ?? '-' }}"
                                                data-lat-inicio="{{ $log->vehicleLog?->latitud_inicio }}"
                                                data-lng-inicio="{{ $log->vehicleLog?->logitud_inicio }}"
                                                data-lat-destino="{{ $log->vehicleLog?->latitud_destino }}"
                                                data-lng-destino="{{ $log->vehicleLog?->logitud_destino }}"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if(auth()->user()?->role !== 'conductor')
                                            <button wire:click="edit({{ $log->id }})" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                                            <button wire:click="delete({{ $log->id }})" onclick="return confirm('Confirmar eliminacion?')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="10" class="text-center py-4 text-muted">Sin registros de combustible</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @elseif ($tableView === 'bitacora')
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 fuel-table bitacora-style">
                            <thead>
                                <tr>
                                    <th rowspan="2">Fecha</th>
                                    <th colspan="2" class="text-center">Kilometraje</th>
                                    <th rowspan="2" class="text-center">Total recorrido (Km)</th>
                                    <th colspan="2" class="text-center">Recorrido</th>
                                    <th rowspan="2">Abastecimiento de combustible</th>
                                    <th rowspan="2">Vehiculo</th>
                                    <th rowspan="2">Conductor</th>
                                    <th rowspan="2" class="text-center">Acciones</th>
                                </tr>
                                <tr class="subhead">
                                    <th class="text-end">Salida</th>
                                    <th class="text-end">Llegada</th>
                                    <th>Inicio</th>
                                    <th>Destino</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicleLogs as $log)
                                    <tr>
                                        <td>{{ optional($log->fecha)->format('d/m/Y') }}</td>
                                        <td class="text-end">{{ $log->kilometraje_salida }}</td>
                                        <td class="text-end">{{ $log->kilometraje_llegada ?? '-' }}</td>
                                        <td class="text-end">
                                            @if($log->kilometraje_salida !== null && $log->kilometraje_llegada !== null)
                                                {{ number_format((float) $log->kilometraje_llegada - (float) $log->kilometraje_salida, 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $log->recorrido_inicio ?? '-' }}</td>
                                        <td>{{ $log->recorrido_destino ?? '-' }}</td>
                                        <td>{{ $log->fuelLog?->galones ? number_format((float) $log->fuelLog->galones, 2) . ' L' : '-' }}</td>
                                        <td>{{ $log->vehicle?->placa ?? '-' }}</td>
                                        <td>{{ $log->driver?->nombre ?? '-' }}</td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary bitacora-map-view-btn"
                                                title="Ver recorrido en mapa"
                                                data-log-id="{{ $log->id }}"
                                                data-fecha="{{ optional($log->fecha)->format('d/m/Y') }}"
                                                data-placa="{{ $log->vehicle?->placa ?? '-' }}"
                                                data-conductor="{{ $log->driver?->nombre ?? '-' }}"
                                                data-recorrido-inicio="{{ $log->recorrido_inicio ?? '-' }}"
                                                data-recorrido-destino="{{ $log->recorrido_destino ?? '-' }}"
                                                data-lat-inicio="{{ $log->latitud_inicio }}"
                                                data-lng-inicio="{{ $log->logitud_inicio }}"
                                                data-lat-destino="{{ $log->latitud_destino }}"
                                                data-lng-destino="{{ $log->logitud_destino }}"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if(auth()->user()?->role !== 'conductor')
                                                @if($log->fuel_log_id)
                                                    <span class="text-muted small">Desde vale</span>
                                                @else
                                                    <button wire:click="editBitacora({{ $log->id }})" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                                                    <button wire:click="deleteBitacora({{ $log->id }})" onclick="return confirm('Confirmar eliminacion?')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center py-4 text-muted">Sin registros de bitacora</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 fuel-table bitacora-style">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Vehiculo</th>
                                    <th>Conductor</th>
                                    <th>Detalle</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($combinedRows as $row)
                                    <tr>
                                        <td>{{ ucfirst($row['tipo']) }} @if($row['tiene_combustible'])<i class="fas fa-gas-pump text-success ms-1"></i>@endif</td>
                                        <td>{{ $row['fecha'] }}</td>
                                        <td>{{ $row['vehiculo'] }}</td>
                                        <td>{{ $row['conductor'] }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $row['detalle_titulo'] ?? 'Detalle' }}</div>
                                            <div>{{ $row['detalle_principal'] ?? '-' }}</div>
                                            @if(!empty($row['detalle_secundario']))
                                                <div class="text-muted small">{{ $row['detalle_secundario'] }}</div>
                                            @endif
                                            @if(!empty($row['detalle_terciario']))
                                                <div class="text-muted small">{{ $row['detalle_terciario'] }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ $row['total'] !== null ? 'BOB' . number_format((float) $row['total'], 2) : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Sin datos para combinar</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        </div>

        @if($tableView === 'fuel')
            <div class="mt-4">{{ $fuelLogs->links() }}</div>
        @elseif($tableView === 'bitacora')
            <div class="mt-4">{{ $vehicleLogs->links() }}</div>
        @elseif($tableView === 'combined')
            <div class="mt-4">{{ $combinedRows->links() }}</div>
        @endif
    @endif

<div class="modal fade" id="bitacoraMapModal" tabindex="-1" aria-labelledby="bitacoraMapModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bitacoraMapModalLabel">
                    <i class="fas fa-route me-2"></i>Recorrido de bitacora
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="small text-muted mb-2" id="bitacora-map-summary">Sin datos.</div>
                <div id="bitacora-view-map" wire:ignore></div>
                <div class="small mt-2 text-muted" id="bitacora-map-detail"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="locationPickerModal" wire:ignore.self tabindex="-1" aria-labelledby="locationPickerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationPickerLabel">
                    <i class="fas fa-map-marked-alt me-2"></i>Seleccionar ubicacion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">Haz clic en el mapa para seleccionar un punto.</p>
                <div id="location-map" wire:ignore></div>
                <div class="mt-3 small text-muted" id="selected-location-preview">Sin ubicacion seleccionada.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirm-location-btn">Usar ubicacion</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        if (window.__fuelKmSyncInitialized) return;
        window.__fuelKmSyncInitialized = true;

        function syncKmSalida(selectId, inputId) {
            const select = document.getElementById(selectId);
            const input = document.getElementById(inputId);
            if (!select || !input) return;

            const selected = select.options[select.selectedIndex];
            if (!selected) return;

            const km = selected.getAttribute('data-km-actual');
            input.value = km !== null && km !== '' ? km : '';
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function syncActiveForm() {
            syncKmSalida('vehicle_id_bitacora', 'kilometraje_salida_bitacora');
            syncKmSalida('vehicle_id_fuel', 'kilometraje_salida_fuel');
        }

        document.addEventListener('change', function (event) {
            const target = event.target;
            if (!(target instanceof HTMLSelectElement)) return;

            if (target.id === 'vehicle_id_bitacora') {
                syncKmSalida('vehicle_id_bitacora', 'kilometraje_salida_bitacora');
            } else if (target.id === 'vehicle_id_fuel') {
                syncKmSalida('vehicle_id_fuel', 'kilometraje_salida_fuel');
            }
        });

        document.addEventListener('livewire:navigated', syncActiveForm);
        document.addEventListener('livewire:initialized', syncActiveForm);
        setTimeout(syncActiveForm, 60);
    })();
</script>
<script>
    (function () {
        if (window.__fuelQrBindingsInitialized) return;
        window.__fuelQrBindingsInitialized = true;

        const componentId = @js($this->getId());
        let scanner = null;
        let running = false;
        let isHandlingDecode = false;
        let cameraDevices = [];
        let cameraRefreshTimer = null;

        const getStatus = () => document.getElementById('qr-status');
        const getCameraBtn = () => document.getElementById('activar-camara-btn');
        const getCameraSelect = () => document.getElementById('camera-select');
        const getImageBtn = () => document.getElementById('seleccionar-imagen-btn');
        const getImageInput = () => document.getElementById('seleccionar-imagen-input');

        function setStatus(text) {
            const el = getStatus();
            if (el) el.textContent = text;
        }

        function setCameraButtonActive(active) {
            const button = getCameraBtn();
            if (!button) return;

            if (active) {
                button.innerHTML = '<i class="fas fa-stop me-1"></i>Desactivar camara';
                button.classList.remove('btn-outline-primary');
                button.classList.add('btn-danger');
                return;
            }

            button.innerHTML = '<i class="fas fa-camera me-1"></i>Activar camara';
            button.classList.remove('btn-danger');
            button.classList.add('btn-outline-primary');
        }

        function getLivewireComponent() {
            if (!window.Livewire) return null;
            return window.Livewire.find(componentId);
        }

        function applyFieldsToForm(fields) {
            if (!fields || typeof fields !== 'object') return;

            Object.entries(fields).forEach(([id, value]) => {
                if (value === undefined || value === null) return;
                const el = document.getElementById(id);
                if (!el) return;

                el.value = value;
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }

        async function stopScanner() {
            if (!scanner || !running) return;
            try {
                await scanner.stop();
                await scanner.clear();
            } catch (_) {
            } finally {
                running = false;
                setCameraButtonActive(false);
            }
        }

        async function ensureScanner() {
            if (!window.Html5Qrcode) {
                setStatus('No se pudo cargar html5-qrcode.');
                return false;
            }

            if (!document.getElementById('qr-reader-modal')) {
                return false;
            }

            if (!scanner) {
                scanner = new Html5Qrcode('qr-reader-modal');
            }

            return true;
        }

        async function loadCameras() {
            const select = getCameraSelect();
            if (!select || !window.Html5Qrcode) return;

            try {
                cameraDevices = await Html5Qrcode.getCameras();
            } catch (_) {
                cameraDevices = [];
            }

            select.innerHTML = '';
            if (!cameraDevices.length) {
                select.innerHTML = '<option value="">No se detectaron camaras</option>';
                select.disabled = true;
                return;
            }

            cameraDevices.forEach((camera, index) => {
                const option = document.createElement('option');
                option.value = camera.id;
                option.textContent = camera.label || ('Camara ' + (index + 1));
                select.appendChild(option);
            });
            select.disabled = false;
        }

        function startCameraRefreshLoop() {
            if (cameraRefreshTimer) return;
            cameraRefreshTimer = setInterval(() => {
                if (document.visibilityState === 'visible') {
                    loadCameras();
                }
            }, 8000);
        }

        function stopCameraRefreshLoop() {
            if (!cameraRefreshTimer) return;
            clearInterval(cameraRefreshTimer);
            cameraRefreshTimer = null;
        }

        async function procesarTextoQR(decodedText) {
            if (!/^https?:\/\//i.test(decodedText || '')) {
                setStatus('QR invalido. Debe contener una URL.');
                return false;
            }

            const component = getLivewireComponent();
            if (!component) {
                setStatus('No se encontro el componente Livewire activo.');
                return false;
            }

            setStatus('Consultando SIAT...');
            const result = await component.call('procesarQR', decodedText);
            if (result && result.ok) {
                applyFieldsToForm(result.fields || {});
                setStatus(result.message || 'Factura procesada correctamente.');
                return true;
            }

            setStatus((result && result.message) ? result.message : 'No se pudo consultar SIAT.');
            return false;
        }

        async function iniciarCamara() {
            const canContinue = await ensureScanner();
            if (!canContinue || running) return;

            try {
                isHandlingDecode = false;
                setStatus('Camara activa. Escaneando QR...');
                const selectedCameraId = getCameraSelect() ? getCameraSelect().value : '';

                await scanner.start(
                    selectedCameraId || { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 260, height: 260 } },
                    async (decodedText) => {
                        if (isHandlingDecode) return;
                        isHandlingDecode = true;
                        await procesarTextoQR(decodedText);
                        await stopScanner();
                    },
                    () => {}
                );

                running = true;
                setCameraButtonActive(true);
            } catch (_) {
                setStatus('No se pudo acceder a la camara.');
            }
        }

        async function procesarImagen(file) {
            const canContinue = await ensureScanner();
            if (!canContinue || !file) return;

            await stopScanner();
            setStatus('Analizando imagen...');

            const imageButton = getImageBtn();
            const imageInput = getImageInput();
            if (imageButton) imageButton.disabled = true;

            let decodedText = null;
            try {
                decodedText = await scanner.scanFile(file, true);
            } catch (_) {
                try {
                    const formData = new FormData();
                    formData.append('image', file);

                    const response = await fetch(@json(route('api.qr.decode')), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': @json(csrf_token())
                        },
                        body: formData
                    });

                    const payload = await response.json();
                    if (response.ok && payload.success && payload.data && payload.data.qr_text) {
                        decodedText = payload.data.qr_text;
                    }
                } catch (_) {
                }
            } finally {
                if (imageButton) imageButton.disabled = false;
                if (imageInput) imageInput.value = '';
            }

            if (!decodedText) {
                setStatus('No se pudo decodificar el QR de la imagen.');
                return;
            }

            const ok = await procesarTextoQR(decodedText);
            if (ok) setStatus('QR procesado correctamente.');
        }

        document.addEventListener('click', async (event) => {
            const cameraButton = event.target.closest('#activar-camara-btn');
            if (cameraButton) {
                if (running) {
                    await stopScanner();
                    setStatus('Camara desactivada.');
                    return;
                }
                await iniciarCamara();
                return;
            }

            const imageButton = event.target.closest('#seleccionar-imagen-btn');
            if (imageButton) {
                const input = getImageInput();
                if (input) input.click();
            }
        });

        document.addEventListener('change', async (event) => {
            const input = event.target;
            if (!(input instanceof HTMLInputElement)) return;
            if (input.id !== 'seleccionar-imagen-input') return;

            const file = input.files && input.files[0];
            await procesarImagen(file);
        });

        window.addEventListener('beforeunload', async () => {
            stopCameraRefreshLoop();
            await stopScanner();
        });

        if (navigator.mediaDevices && typeof navigator.mediaDevices.addEventListener === 'function') {
            navigator.mediaDevices.addEventListener('devicechange', loadCameras);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                loadCameras();
            }
        });

        document.addEventListener('livewire:navigated', loadCameras);
        setTimeout(loadCameras, 300);
        startCameraRefreshLoop();
    })();
</script>
<script>
    (function () {
        if (window.__fuelBitacoraMapViewerInitialized) return;
        window.__fuelBitacoraMapViewerInitialized = true;

        const modalEl = document.getElementById('bitacoraMapModal');
        if (!modalEl || !window.L) return;

        const summaryEl = document.getElementById('bitacora-map-summary');
        const detailEl = document.getElementById('bitacora-map-detail');
        const mapContainerId = 'bitacora-view-map';
        let map = null;
        let layers = [];
        let pendingPayload = null;

        function toNumber(value) {
            const n = Number(value);
            return Number.isFinite(n) ? n : null;
        }

        function extractCoordinates(text) {
            if (!text) return [null, null];
            const m = String(text).match(/(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/);
            if (!m) return [null, null];
            return [toNumber(m[1]), toNumber(m[2])];
        }

        function validLatLng(lat, lng) {
            return lat !== null && lng !== null && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180;
        }

        function ensureMap() {
            if (map) return;
            map = L.map(mapContainerId).setView([-16.5, -68.15], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
        }

        function clearLayers() {
            if (!map) return;
            layers.forEach((layer) => map.removeLayer(layer));
            layers = [];
        }

        function renderRoute(data) {
            ensureMap();
            clearLayers();

            const fromText = data.recorridoInicio || '-';
            const toText = data.recorridoDestino || '-';
            if (summaryEl) {
                summaryEl.textContent = `Bitacora #${data.logId} | Fecha: ${data.fecha} | Vehiculo: ${data.placa} | Conductor: ${data.conductor}`;
            }
            if (detailEl) {
                detailEl.textContent = `Inicio: ${fromText} | Destino: ${toText}`;
            }

            let fromLat = toNumber(data.latInicio);
            let fromLng = toNumber(data.lngInicio);
            let toLat = toNumber(data.latDestino);
            let toLng = toNumber(data.lngDestino);

            if (!validLatLng(fromLat, fromLng)) {
                const coords = extractCoordinates(fromText);
                fromLat = coords[0];
                fromLng = coords[1];
            }
            if (!validLatLng(toLat, toLng)) {
                const coords = extractCoordinates(toText);
                toLat = coords[0];
                toLng = coords[1];
            }

            const points = [];
            if (validLatLng(fromLat, fromLng)) points.push([fromLat, fromLng]);
            if (validLatLng(toLat, toLng)) points.push([toLat, toLng]);

            if (!points.length) {
                if (detailEl) {
                    detailEl.textContent += ' | No hay coordenadas validas para mostrar en el mapa.';
                }
                map.setView([-16.5, -68.15], 11);
                return;
            }

            if (validLatLng(fromLat, fromLng)) {
                const start = L.marker([fromLat, fromLng]).addTo(map)
                    .bindPopup(`<strong>Inicio</strong><br>${fromText}`);
                layers.push(start);
            }

            if (validLatLng(toLat, toLng)) {
                const end = L.marker([toLat, toLng]).addTo(map)
                    .bindPopup(`<strong>Destino</strong><br>${toText}`);
                layers.push(end);
            }

            if (points.length === 2) {
                const line = L.polyline(points, {
                    color: '#00509d',
                    weight: 4,
                    opacity: 0.8,
                }).addTo(map);
                layers.push(line);
            }

            map.fitBounds(L.latLngBounds(points), { padding: [40, 40], maxZoom: 16 });
        }

        document.addEventListener('click', function (event) {
            const btn = event.target.closest('.bitacora-map-view-btn');
            if (!btn) return;

            pendingPayload = {
                logId: btn.getAttribute('data-log-id') || '-',
                fecha: btn.getAttribute('data-fecha') || '-',
                placa: btn.getAttribute('data-placa') || '-',
                conductor: btn.getAttribute('data-conductor') || '-',
                recorridoInicio: btn.getAttribute('data-recorrido-inicio') || '-',
                recorridoDestino: btn.getAttribute('data-recorrido-destino') || '-',
                latInicio: btn.getAttribute('data-lat-inicio'),
                lngInicio: btn.getAttribute('data-lng-inicio'),
                latDestino: btn.getAttribute('data-lat-destino'),
                lngDestino: btn.getAttribute('data-lng-destino'),
            };

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });

        modalEl.addEventListener('shown.bs.modal', function () {
            if (!pendingPayload) return;
            renderRoute(pendingPayload);
            if (map) {
                map.invalidateSize();
                setTimeout(() => map.invalidateSize(), 120);
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            clearLayers();
            pendingPayload = null;
        });
    })();
</script>
<script>
    (function () {
        if (!window.__fuelMapPickerState) {
            window.__fuelMapPickerState = {
                map: null,
                marker: null,
                selected: null,
                targetInputId: null,
                targetLatId: null,
                targetLngId: null,
                handlersBound: false,
            };
        }

        const state = window.__fuelMapPickerState;
        const BOLIVIA_BOUNDS = L.latLngBounds(
            L.latLng(-22.95, -69.75),
            L.latLng(-9.55, -57.35)
        );

        function getModalEl() {
            return document.getElementById('locationPickerModal');
        }

        function getPreviewEl() {
            return document.getElementById('selected-location-preview');
        }

        function getConfirmBtn() {
            return document.getElementById('confirm-location-btn');
        }

        function getMapLivewireComponent() {
            const modalEl = getModalEl();
            if (!modalEl || !window.Livewire) return null;
            const root = modalEl.closest('[wire\\:id]');
            if (!root) return null;
            const wireId = root.getAttribute('wire:id');
            if (!wireId) return null;
            return window.Livewire.find(wireId);
        }

        function updatePreview(text) {
            const previewEl = getPreviewEl();
            if (previewEl) previewEl.textContent = text;
        }

        async function reverseGeocode(lat, lng) {
            try {
                const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&countrycodes=bo&accept-language=es&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`;
                const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return null;
                const data = await response.json();
                return data && data.display_name ? data.display_name : null;
            } catch (_) {
                return null;
            }
        }

        function setInputValue(inputId, value) {
            const input = document.getElementById(inputId);
            if (!input) return;
            input.value = value;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));

            const component = getMapLivewireComponent();
            if (!component) return;

            const model =
                input.getAttribute('wire:model') ||
                input.getAttribute('wire:model.live') ||
                input.getAttribute('wire:model.lazy') ||
                input.getAttribute('wire:model.defer');

            if (model) component.set(model, value);
        }

        function pushCoordinatesToLivewire(lat, lng, latInputId, lngInputId) {
            const component = getMapLivewireComponent();
            if (!component) return;

            const latValue = Number.parseFloat(lat);
            const lngValue = Number.parseFloat(lng);
            if (!Number.isFinite(latValue) || !Number.isFinite(lngValue)) return;

            const latMap = {
                latitud_inicio: 'latitud_inicio',
                latitud_inicio_bitacora: 'latitud_inicio',
                latitud_destino: 'latitud_destino',
                latitud_destino_bitacora: 'latitud_destino',
            };
            const lngMap = {
                logitud_inicio: 'logitud_inicio',
                logitud_inicio_bitacora: 'logitud_inicio',
                logitud_destino: 'logitud_destino',
                logitud_destino_bitacora: 'logitud_destino',
            };

            if (latInputId && latMap[latInputId]) component.set(latMap[latInputId], latValue);
            if (lngInputId && lngMap[lngInputId]) component.set(lngMap[lngInputId], lngValue);
        }

        function initMapIfNeeded() {
            if (!window.L) return;
            if (state.map) return;
            const mapContainer = document.getElementById('location-map');
            if (!mapContainer) return;

            state.map = L.map(mapContainer, {
                maxBounds: BOLIVIA_BOUNDS,
                maxBoundsViscosity: 1.0,
            }).setView([-16.5, -68.15], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(state.map);
            state.map.fitBounds(BOLIVIA_BOUNDS);

            state.map.on('click', async function (e) {
                if (!BOLIVIA_BOUNDS.contains(e.latlng)) {
                    updatePreview('Solo se permiten ubicaciones dentro de Bolivia.');
                    return;
                }

                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                if (!state.marker) state.marker = L.marker([lat, lng]).addTo(state.map);
                else state.marker.setLatLng([lat, lng]);

                updatePreview('Buscando nombre del lugar...');
                const placeName = await reverseGeocode(lat, lng);
                state.selected = {
                    lat: lat,
                    lng: lng,
                    name: placeName || 'Ubicacion seleccionada (Bolivia)'
                };
                updatePreview(`${state.selected.name} (${lat.toFixed(6)}, ${lng.toFixed(6)})`);
            });
        }

        function bindHandlersOnce() {
            if (state.handlersBound) return;
            state.handlersBound = true;

            document.addEventListener('click', function (event) {
                const btn = event.target.closest('.location-picker-btn');
                if (!btn) return;

                state.targetInputId = btn.getAttribute('data-target-input');
                state.targetLatId = btn.getAttribute('data-target-lat');
                state.targetLngId = btn.getAttribute('data-target-lng');
                state.selected = null;
                updatePreview('Sin ubicacion seleccionada.');

                if (state.marker && state.map) {
                    state.map.removeLayer(state.marker);
                    state.marker = null;
                }

                const modalEl = getModalEl();
                if (!modalEl) return;
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });

            document.addEventListener('shown.bs.modal', function (event) {
                if (event.target && event.target.id === 'locationPickerModal') {
                    initMapIfNeeded();
                    if (state.map) setTimeout(() => state.map.invalidateSize(), 120);
                }
            });

            document.addEventListener('click', function (event) {
                const btn = event.target.closest('#confirm-location-btn');
                if (!btn) return;

                if (!state.selected || !state.targetInputId) {
                    updatePreview('Selecciona un punto en el mapa primero.');
                    return;
                }
                if (!BOLIVIA_BOUNDS.contains(L.latLng(state.selected.lat, state.selected.lng))) {
                    updatePreview('Solo se permiten ubicaciones dentro de Bolivia.');
                    return;
                }

                const text = state.selected.name;
                setInputValue(state.targetInputId, text);
                if (state.targetLatId) setInputValue(state.targetLatId, state.selected.lat.toFixed(8));
                if (state.targetLngId) setInputValue(state.targetLngId, state.selected.lng.toFixed(8));
                pushCoordinatesToLivewire(state.selected.lat, state.selected.lng, state.targetLatId, state.targetLngId);

                const modalEl = getModalEl();
                if (!modalEl) return;
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();
            });
        }

        bindHandlersOnce();
    })();
</script>
<script>
    (function () {
        if (window.__fuelPdfDownloadInit) return;
        window.__fuelPdfDownloadInit = true;

        function parseFilenameFromDisposition(disposition) {
            if (!disposition) return 'bitacora-combustible.pdf';
            const match = disposition.match(/filename="?([^";]+)"?/i);
            if (!match || !match[1]) return 'bitacora-combustible.pdf';
            return match[1];
        }

        async function handleDownload(button) {
            const url = button?.getAttribute('data-url');
            if (!url) return;

            button.disabled = true;
            try {
                if (!('showSaveFilePicker' in window)) {
                    const anchor = document.createElement('a');
                    anchor.href = url;
                    anchor.download = 'bitacora-combustible.pdf';
                    anchor.rel = 'noopener';
                    anchor.style.display = 'none';
                    document.body.appendChild(anchor);
                    anchor.click();
                    anchor.remove();
                    return;
                }

                const response = await fetch(url, { credentials: 'same-origin' });
                if (!response.ok) throw new Error('No se pudo descargar el PDF.');

                const blob = await response.blob();
                const filename = parseFilenameFromDisposition(response.headers.get('Content-Disposition'));

                const fileHandle = await window.showSaveFilePicker({
                    suggestedName: filename,
                    types: [{
                        description: 'Archivo PDF',
                        accept: { 'application/pdf': ['.pdf'] }
                    }]
                });

                const writable = await fileHandle.createWritable();
                await writable.write(blob);
                await writable.close();
            } catch (error) {
                if (error && (error.name === 'AbortError' || error.name === 'NotAllowedError')) {
                    return;
                }
                alert('No se pudo generar el PDF en este momento. Intenta nuevamente.');
            } finally {
                button.disabled = false;
            }
        }

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.download-pdf-btn');
            if (!button) return;
            event.preventDefault();
            handleDownload(button);
        });
    })();
</script>
</div>
