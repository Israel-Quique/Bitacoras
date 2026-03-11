@extends('layouts.app')

@section('title', isset($fuelLog) ? 'Editar Factura de Combustible' : 'Nueva Factura de Combustible')

@section('content')
<div class="fuel-hero card border-0 mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge text-bg-light border fw-semibold mb-2">Modulo de Carga</span>
            <h1 class="page-title mb-1">
                <i class="fas fa-file-invoice-dollar me-2"></i>{{ isset($fuelLog) ? 'Editar Factura' : 'Nueva Factura de Combustible' }}
            </h1>
            <p class="text-muted mb-0">Registro con lectura QR y calculo automatico por detalle.</p>
        </div>
        <a href="{{ route('fuel-logs.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<div id="loader-wrapper" style="display: none;">
    <div class="loader-content">
        <img src="{{ asset('images/logo.gif') }}" alt="Cargando..." width="150" height="150">
        <div class="spinner"></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm flux-surface">
            <div class="card-body">
                <form id="fuel-invoice-form" action="{{ isset($fuelLog) ? route('fuel-logs.update', $fuelLog) : route('fuel-logs.store') }}" method="POST">
                    @csrf
                    @if(isset($fuelLog))
                        @method('PUT')
                    @endif

                    <h6 class="section-title"><i class="fas fa-receipt me-2"></i>Datos de Factura</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="numero_factura" class="form-label fw-bold">Numero Factura <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="numero_factura"
                                name="numero_factura"
                                class="form-control @error('numero_factura') is-invalid @enderror"
                                value="{{ old('numero_factura', $fuelLog->numero_factura ?? '') }}"
                                required
                            >
                            @error('numero_factura')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_emision" class="form-label fw-bold">Fecha Emision <span class="text-danger">*</span></label>
                            <input
                                type="datetime-local"
                                id="fecha_emision"
                                name="fecha_emision"
                                class="form-control @error('fecha_emision') is-invalid @enderror"
                                value="{{ old('fecha_emision', isset($fuelLog) ? optional($fuelLog->fecha_emision)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                                required
                            >
                            @error('fecha_emision')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nombre_cliente" class="form-label fw-bold">Nombre Cliente <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="nombre_cliente"
                                name="nombre_cliente"
                                class="form-control @error('nombre_cliente') is-invalid @enderror"
                                value="{{ old('nombre_cliente', $fuelLog->nombre_cliente ?? '') }}"
                                required
                            >
                            @error('nombre_cliente')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="section-title"><i class="fas fa-id-card me-2"></i>Asignacion y Emisor</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="vehicle_id" class="form-label fw-bold">Vehiculo <span class="text-danger">*</span></label>
                            <select id="vehicle_id" name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Seleccionar vehiculo...</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                            data-km-actual="{{ $vehicle->kilometraje_actual ?? $vehicle->kilometraje_inicial ?? $vehicle->kilometraje ?? '' }}"
                                            {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->placa }} - {{ $vehicle->brand->nombre ?? 'Sin marca' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="driver_id" class="form-label fw-bold">Conductor <span class="text-danger">*</span></label>
                            <select id="driver_id" name="driver_id" class="form-select @error('driver_id') is-invalid @enderror" required>
                                <option value="">Seleccionar conductor...</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                        {{ $driver->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('driver_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="section-title"><i class="fas fa-route me-2"></i>Ruta y Kilometraje</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="razon_social_emisor" class="form-label fw-bold">Razon Social Emisor</label>
                            <input
                                type="text"
                                id="razon_social_emisor"
                                name="razon_social_emisor"
                                class="form-control"
                                value="{{ old('razon_social_emisor') }}"
                            >
                        </div>
                        <div class="col-md-5">
                            <label for="direccion_emisor" class="form-label fw-bold">Direccion</label>
                            <input
                                type="text"
                                id="direccion_emisor"
                                name="direccion_emisor"
                                class="form-control"
                                value="{{ old('direccion_emisor') }}"
                            >
                        </div>
                        <div class="col-md-3">
                            {{-- muestra la cantidad de litros detectada en el QR, sólo informativa --}}
                            <label for="cantidad_qr" class="form-label fw-bold">Litros cargados (QR)</label>
                            <input
                                type="number"
                                step="0.00001"
                                min="0.00001"
                                id="cantidad_qr"
                                name="cantidad_qr"
                                class="form-control"
                                value="{{ old('cantidad_qr') }}"
                            >
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="kilometraje_salida" class="form-label fw-bold">Kilometraje Salida <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" id="kilometraje_salida" name="kilometraje_salida" class="form-control @error('kilometraje_salida') is-invalid @enderror" value="{{ old('kilometraje_salida') }}" required>
                            @error('kilometraje_salida')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="kilometraje_llegada" class="form-label fw-bold">Kilometraje Llegada</label>
                            <input type="number" step="0.01" min="0" id="kilometraje_llegada" name="kilometraje_llegada" class="form-control @error('kilometraje_llegada') is-invalid @enderror" value="{{ old('kilometraje_llegada') }}">
                            @error('kilometraje_llegada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="recorrido_inicio" class="form-label fw-bold">Recorrido Inicio <span class="text-danger">*</span></label>
                            <input type="text" id="recorrido_inicio" name="recorrido_inicio" class="form-control @error('recorrido_inicio') is-invalid @enderror" value="{{ old('recorrido_inicio') }}" required>
                            @error('recorrido_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="recorrido_destino" class="form-label fw-bold">Recorrido Destino <span class="text-danger">*</span></label>
                            <input type="text" id="recorrido_destino" name="recorrido_destino" class="form-control @error('recorrido_destino') is-invalid @enderror" value="{{ old('recorrido_destino') }}" required>
                            @error('recorrido_destino')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="details-header mb-2">
                        <h6 class="section-title mb-0"><i class="fas fa-list-ul me-2"></i>Detalle de Combustible</h6>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge text-bg-light border" id="details-count-badge">0 items</span>
                            <span class="badge text-bg-light border" id="details-litros-badge">0.00000 litros</span>
                            <span class="badge text-bg-light border" id="details-price-badge">0.00 promedio</span>
                            <button type="button" id="add-detail-row" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-plus me-1"></i>Agregar fila
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive table-wrapper table-container-scroll mb-3">
                        <table class="table table-sm align-middle flux-table" id="details-table">
                            <thead class="table-light sticky">
                                <tr>
                                    <th class="flux-table-header">Cantidad</th>
                                    <th class="flux-table-header">Precio Unitario</th>
                                    <th class="flux-table-header">Subtotal</th>
                                    <th class="flux-table-header" style="width: 70px;">Accion</th>
                                </tr>
                            </thead>
                            <tbody id="details-body">
                                @php
                                    $oldDetails = old('details');
                                    $detailsSource = $oldDetails ?? (isset($fuelLog) ? $fuelLog->details->map(fn($d) => [
                                        'cantidad' => $d->cantidad,
                                        'precio_unitario' => $d->precio_unitario,
                                    ])->toArray() : [['cantidad' => '', 'precio_unitario' => '']]);
                                @endphp
                                @foreach($detailsSource as $i => $detail)
                                    <tr class="detail-row">
                                        <td>
                                            <input type="number" step="0.00001" min="0.00001" name="details[{{ $i }}][cantidad]" class="form-control detail-cantidad" value="{{ $detail['cantidad'] }}" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0.01" name="details[{{ $i }}][precio_unitario]" class="form-control detail-precio" value="{{ $detail['precio_unitario'] }}" required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control detail-subtotal bg-light" readonly value="0.00">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-detail-row">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-end">Monto Total:</th>
                                    <th><input type="text" id="monto_total_display" class="form-control bg-light fw-bold text-success" readonly value="0.00"></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary px-4 btn-save">
                            <i class="fas fa-save me-2"></i>{{ isset($fuelLog) ? 'Actualizar Factura' : 'Guardar Factura' }}
                        </button>
                        <a href="{{ route('fuel-logs.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm flux-surface qr-card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="fas fa-qrcode me-2"></i>Escaner QR Factura</h6>
                <p class="text-muted small mb-3">Escanea desde camara o imagen para precargar datos y luego consultar SIAT.</p>
                <div class="d-flex gap-2 mb-2">
                    <button type="button" id="activar-camara-btn" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-camera me-1"></i>Activar camara
                    </button>
                    <button type="button" id="seleccionar-imagen-btn" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-image me-1"></i>Seleccionar imagen
                    </button>
                    <button type="button" id="consultar-siat-btn" class="btn btn-success btn-sm" disabled>
                        <i class="fas fa-cloud-download-alt me-1"></i>Consultar SIAT
                    </button>
                    <input type="file" id="seleccionar-imagen-input" accept="image/*" class="d-none">
                </div>
                <div class="mb-2">
                    <label for="camera-select" class="form-label mb-1">Camara a usar</label>
                    <select id="camera-select" class="form-select form-select-sm">
                        <option value="">Detectando camaras...</option>
                    </select>
                    <small id="camera-list-info" class="text-muted d-block mt-1">Esperando permisos de camara...</small>
                </div>
                <div id="qr-reader" class="w-100 rounded border bg-light" style="min-height: 240px;"></div>
                <small id="camera-status" class="text-muted d-block mt-2">La camara esta apagada.</small>
                <div class="mt-2">
                    <small class="text-muted d-block">Resultado QR:</small>
                    <div id="qr-result" class="small fw-semibold text-break">Sin leer</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fuel-hero {
        background: linear-gradient(135deg, #ffffff 0%, #f6f9ff 55%, #eef3ff 100%);
        border: 1px solid #dbe6fb;
        border-radius: 14px;
    }

    .flux-surface {
        border: 1px solid #e6edf8;
        border-radius: 14px;
    }

    .section-title {
        font-size: 0.92rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #29476d;
        text-transform: uppercase;
        margin-bottom: 0.85rem;
    }

    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-save {
        box-shadow: 0 10px 18px rgba(0, 51, 102, 0.18);
    }

    .qr-card {
        position: sticky;
        top: 1rem;
    }

    @media (max-width: 991px) {
        .qr-card {
            position: static;
        }
    }

    #qr-reader video {
        filter: contrast(1.2) brightness(1.1);
    }

    #loader-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #ffffff;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.5s ease;
    }

    #loader-wrapper.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .loader-content {
        text-align: center;
    }

    .loader-content img {
        width: 150px;
        animation: pulse 1.5s infinite;
        margin-bottom: 20px;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script src="https://unpkg.com/html5-qrcode"></script>
@php
    $fuelFormConfig = [
        'assignments' => $assignments ?? [],
        'scrape_url' => route('fuel-logs.scrape-from-qr'),
        'qr_decode_url' => route('api.qr.decode'),
    ];
@endphp
<script id="fuel-form-config" type="application/json">{!! json_encode($fuelFormConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('fuel-invoice-form');
        const fechaInput = document.getElementById('fecha_emision');
        const numeroFacturaInput = document.getElementById('numero_factura');
        const nombreClienteInput = document.getElementById('nombre_cliente');
        const vehicleInput = document.getElementById('vehicle_id');
        const driverInput = document.getElementById('driver_id');
        const kilometrajeSalidaInput = document.getElementById('kilometraje_salida');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const configNode = document.getElementById('fuel-form-config');
        let fuelFormConfig = {};
        if (configNode) {
            try {
                fuelFormConfig = JSON.parse(configNode.textContent || '{}');
            } catch (_) {
                fuelFormConfig = {};
            }
        }
        const assignments = Array.isArray(fuelFormConfig.assignments) ? fuelFormConfig.assignments : [];
        const razonSocialEmisorInput = document.getElementById('razon_social_emisor');
        const direccionEmisorInput = document.getElementById('direccion_emisor');
        const cantidadQrInput = document.getElementById('cantidad_qr');

        const detailsBody = document.getElementById('details-body');
        const addDetailRowBtn = document.getElementById('add-detail-row');
        const montoTotalDisplay = document.getElementById('monto_total_display');
        const detailsCountBadge = document.getElementById('details-count-badge');
        const detailsLitrosBadge = document.getElementById('details-litros-badge');
        const detailsPriceBadge = document.getElementById('details-price-badge');

        const activarCamaraBtn = document.getElementById('activar-camara-btn');
        const seleccionarImagenBtn = document.getElementById('seleccionar-imagen-btn');
        const consultarSiatBtn = document.getElementById('consultar-siat-btn');
        const seleccionarImagenInput = document.getElementById('seleccionar-imagen-input');
        const cameraSelect = document.getElementById('camera-select');
        const cameraListInfo = document.getElementById('camera-list-info');
        const qrReader = document.getElementById('qr-reader');
        const cameraStatus = document.getElementById('camera-status');
        const qrResult = document.getElementById('qr-result');
        const scrapeUrl = typeof fuelFormConfig.scrape_url === 'string' ? fuelFormConfig.scrape_url : '';
        const qrDecodeUrl = typeof fuelFormConfig.qr_decode_url === 'string' ? fuelFormConfig.qr_decode_url : '';
        const loaderWrapper = document.getElementById('loader-wrapper');

        // Funciones para mostrar/ocultar loader con tiempo maximo de bloqueo (default 10s)
        let loaderTimeoutId = null;
        const LOADER_MAX_MS = 10000; // 10 segundos

        function clearLoaderTimeout() {
            if (loaderTimeoutId) {
                clearTimeout(loaderTimeoutId);
                loaderTimeoutId = null;
            }
        }

        // showLoader acepta opcionalmente un tiempo en ms; si se pasa, usa ese timeout
        function showLoader(ms) {
            if (!loaderWrapper) return;
            loaderWrapper.style.display = 'flex';
            loaderWrapper.classList.remove('hidden');

            clearLoaderTimeout();

            const timeout = (typeof ms === 'number' && ms > 0) ? ms : LOADER_MAX_MS;

            loaderTimeoutId = setTimeout(() => {
                if (!loaderWrapper) return;
                loaderWrapper.classList.add('hidden');
                setTimeout(() => {
                    loaderWrapper.style.display = 'none';
                }, 500);
                loaderTimeoutId = null;
            }, timeout);
        }

        function showLoaderWithMs(ms) {
            showLoader(ms);
        }

        function hideLoader() {
            if (!loaderWrapper) return;
            clearLoaderTimeout();
            loaderWrapper.classList.add('hidden');
            setTimeout(() => {
                loaderWrapper.style.display = 'none';
            }, 500);
        }

        const html5QrCode = (window.Html5Qrcode && qrReader) ? new Html5Qrcode('qr-reader') : null;
        let isCameraRunning = false;
        let isHandlingDecode = false;
        let cameraList = [];
        let pendingQrUrl = null;

        function rebuildIndexes() {
            const rows = detailsBody.querySelectorAll('.detail-row');
            rows.forEach(function (row, i) {
                row.querySelector('.detail-cantidad').name = `details[${i}][cantidad]`;
                row.querySelector('.detail-precio').name = `details[${i}][precio_unitario]`;
            });
        }

        function calculateTotals() {
            let total = 0;
            let totalLitros = 0;
            let totalPrecio = 0;
            let validPrecioCount = 0;
            detailsBody.querySelectorAll('.detail-row').forEach(function (row) {
                const cantidad = parseFloat(row.querySelector('.detail-cantidad').value) || 0;
                const precio = parseFloat(row.querySelector('.detail-precio').value) || 0;
                const subtotal = cantidad * precio;
                row.querySelector('.detail-subtotal').value = subtotal.toFixed(2);
                total += subtotal;
                totalLitros += cantidad;
                if (precio > 0) {
                    totalPrecio += precio;
                    validPrecioCount += 1;
                }
            });
            montoTotalDisplay.value = total.toFixed(2);

            if (detailsCountBadge) {
                const rows = detailsBody.querySelectorAll('.detail-row').length;
                detailsCountBadge.textContent = `${rows} item${rows === 1 ? '' : 's'}`;
            }
            if (detailsLitrosBadge) {
                detailsLitrosBadge.textContent = `${totalLitros.toFixed(5)} litros`;
            }
            if (detailsPriceBadge) {
                const avgPrice = validPrecioCount > 0 ? (totalPrecio / validPrecioCount) : 0;
                detailsPriceBadge.textContent = `${avgPrice.toFixed(2)} promedio`;
            }
        }

        function addDetailRow(cantidad = '', precio = '') {
            const row = document.createElement('tr');
            row.className = 'detail-row';
            row.innerHTML = `
                <td><input type="number" step="0.00001" min="0.00001" class="form-control detail-cantidad" value="${cantidad}" required></td>
                <td><input type="number" step="0.01" min="0.01" class="form-control detail-precio" value="${precio}" required></td>
                <td><input type="text" class="form-control detail-subtotal bg-light" readonly value="0.00"></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-detail-row"><i class="fas fa-trash"></i></button></td>
            `;
            detailsBody.appendChild(row);
            rebuildIndexes();
            calculateTotals();
        }

        function setCameraButtonState(isActive) {
            activarCamaraBtn.classList.remove('btn-outline-primary', 'btn-danger');
            activarCamaraBtn.classList.add(isActive ? 'btn-danger' : 'btn-outline-primary');
            activarCamaraBtn.innerHTML = isActive
                ? '<i class="fas fa-stop me-1"></i>Desactivar camara'
                : '<i class="fas fa-camera me-1"></i>Activar camara';
        }

        function applyQrResult(decodedText, source) {
            qrResult.textContent = decodedText; 
            cameraStatus.textContent = 'QR leido desde ' + source + '.';
        }

        function setPendingQr(url) {
            pendingQrUrl = url;
            if (consultarSiatBtn) {
                consultarSiatBtn.disabled = !pendingQrUrl;
            }
        }

        function toDatetimeLocal(value) {
            if (!value || typeof value !== 'string') return '';
            const normalized = value.trim().replace(' ', 'T');
            return normalized.length >= 16 ? normalized.slice(0, 16) : normalized;
        }
        function replaceDetails(details) {
            if (!Array.isArray(details) || details.length === 0) return;
            detailsBody.innerHTML = '';
            details.forEach(function (d) {
                addDetailRow(d.cantidad ?? '', d.precio_unitario ?? '');
            });
            rebuildIndexes();
            calculateTotals();
        }

        function applyDataToForm(data) {
            if (!data || typeof data !== 'object') return;

            if (data.numero_factura && numeroFacturaInput) {
                numeroFacturaInput.value = data.numero_factura;
            }
            if (data.nombre_cliente && nombreClienteInput) {
                nombreClienteInput.value = data.nombre_cliente;
            }
            if (data.fecha_emision && fechaInput) {
                fechaInput.value = toDatetimeLocal(data.fecha_emision);
            }
            if (data.razonSocialEmisor && razonSocialEmisorInput) {
                razonSocialEmisorInput.value = data.razonSocialEmisor;
            }
            if (data.direccion && direccionEmisorInput) {
                direccionEmisorInput.value = data.direccion;
            }
            if ((data.cantidad ?? data.galones) && cantidadQrInput) {
                cantidadQrInput.value = data.cantidad ?? data.galones;
            }
            if (Array.isArray(data.details) && data.details.length > 0) {
                replaceDetails(data.details);
            } else {
                const cantidad = data.cantidad ?? data.galones;
                const precio = data.precio_unitario ?? data.precio_galon;
                if (cantidad !== undefined && precio !== undefined) {
                    replaceDetails([{ cantidad, precio_unitario: precio }]);
                }
            }
        }

        function looksLikeUrl(text) {
            return /^https?:\/\//i.test((text || '').trim());
        }

        function firstQueryValue(params, keys) {
            for (const key of keys) {
                const value = params.get(key);
                if (value && String(value).trim() !== '') {
                    return String(value).trim();
                }
            }
            return null;
        }

        function parseQuickDataFromQrUrl(urlText) {
            try {
                const parsed = new URL(urlText);
                const params = parsed.searchParams;
                return {
                    numero_factura: firstQueryValue(params, ['numero_factura', 'nro_factura', 'nrofactura', 'factura', 'numero', 'nf', 'numeroFactura', 'nro']),
                    nombre_cliente: firstQueryValue(params, ['nombre_cliente', 'cliente', 'nombre', 'razon_social_cliente', 'razonSocial']),
                    fecha_emision: firstQueryValue(params, ['fecha_emision', 'fecha', 'date', 'fechaEmision']),
                    razonSocialEmisor: firstQueryValue(params, ['razonSocialEmisor', 'razon_social', 'nombre_estacion']),
                    direccion: firstQueryValue(params, ['direccion', 'direccionEstacion']),
                    cantidad: firstQueryValue(params, ['cantidad', 'litros', 'volumen']),
                    precio_unitario: firstQueryValue(params, ['precio_unitario', 'precio', 'pu', 'precioUnitario']),
                };
            } catch (_) {
                return null;
            }
        }

        function getSelectedDate() {
            if (!fechaInput || !fechaInput.value) return null;
            return String(fechaInput.value).slice(0, 10);
        }

        function pickAssignment(list, predicate) {
            const date = getSelectedDate();
            if (!date) return null;

            const matches = list.filter((item) => {
                if (!predicate(item)) return false;
                const start = (item.fecha_inicio || '').slice(0, 10);
                const end = item.fecha_fin ? String(item.fecha_fin).slice(0, 10) : null;
                if (!start || start > date) return false;
                if (end && end < date) return false;
                return true;
            });

            if (!matches.length) return null;
            matches.sort((a, b) => (String(a.fecha_inicio) < String(b.fecha_inicio) ? 1 : -1));
            return matches[0];
        }

        function syncDriverByVehicle() {
            if (!vehicleInput || !driverInput || !vehicleInput.value) return;
            const assignment = pickAssignment(assignments, (a) => String(a.vehicle_id) === String(vehicleInput.value));
            if (assignment && assignment.driver_id) {
                driverInput.value = String(assignment.driver_id);
            }
        }

        function syncVehicleByDriver() {
            if (!vehicleInput || !driverInput || !driverInput.value) return;
            const assignment = pickAssignment(assignments, (a) => String(a.driver_id) === String(driverInput.value));
            if (assignment && assignment.vehicle_id) {
                vehicleInput.value = String(assignment.vehicle_id);
                syncKilometrajeByVehicle(true);
            }
        }

        function syncKilometrajeByVehicle(force = false) {
            if (!vehicleInput || !kilometrajeSalidaInput) return;

            const selectedOption = vehicleInput.options[vehicleInput.selectedIndex];
            if (!selectedOption) return;

            const kmActual = selectedOption.getAttribute('data-km-actual');
            if (kmActual === null || kmActual === '') return;

            if (force || kilometrajeSalidaInput.value === '') {
                kilometrajeSalidaInput.value = kmActual;
            }
        }

        async function scrapeFromQrUrl(url) {
            showLoader();
            const startTime = performance.now();
            try {
                if (!scrapeUrl) {
                    cameraStatus.textContent = 'No hay endpoint de scraping configurado.';
                    hideLoader();
                    return;
                }
                if (consultarSiatBtn) consultarSiatBtn.disabled = true;
                cameraStatus.textContent = 'Consultando pagina del QR...';
                const response = await fetch(scrapeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ url: url })
                });

                const payload = await response.json();
                if (!response.ok) {
                    cameraStatus.textContent = (payload && payload.message) ? payload.message : 'No se pudo extraer informacion de la URL.';
                    hideLoader();
                    return;
                }

                const data = payload && payload.data ? payload.data : null;
                if (!data) {
                    cameraStatus.textContent = 'No se pudo extraer informacion de la URL.';
                    hideLoader();
                    return;
                }

                applyDataToForm(data);

                const elapsed = Math.round(performance.now() - startTime);
                cameraStatus.textContent = (payload.message || 'Datos de factura cargados desde la URL.') + ` (scraping ${elapsed} ms)`;
                setPendingQr(null);
                hideLoader();
            } catch (_) {
                cameraStatus.textContent = 'Error al hacer scraping de la URL del QR.';
                hideLoader();
            } finally {
                if (consultarSiatBtn && pendingQrUrl) consultarSiatBtn.disabled = false;
            }
        }

        function handleDecodedQr(decodedText, source) {
            applyQrResult(decodedText, source);
            if (looksLikeUrl(decodedText)) {
                setPendingQr(decodedText.trim());
                const quickData = parseQuickDataFromQrUrl(decodedText);
                if (quickData) {
                    applyDataToForm(quickData);
                    cameraStatus.textContent = 'QR leido. Revisa datos rapidos y pulsa "Consultar SIAT" cuando quieras.';
                } else {
                    cameraStatus.textContent = 'QR leido. Pulsa "Consultar SIAT" para cargar datos completos.';
                }
            } else {
                setPendingQr(null);
                cameraStatus.textContent = 'QR leido, pero no contiene una URL valida para SIAT.';
            }
        }

        async function stopCameraIfRunning() {
            if (!html5QrCode || !isCameraRunning) return;
            try {
                await html5QrCode.stop();
                await html5QrCode.clear();
            } catch (_) {}
            isCameraRunning = false;
            setCameraButtonState(false);
        }

        async function loadCameraOptions() {
            if (!window.Html5Qrcode || !cameraSelect) return;
            try {
                const cameras = await Html5Qrcode.getCameras();
                cameraList = Array.isArray(cameras) ? cameras : [];
                cameraSelect.innerHTML = '';
                if (cameraList.length === 0) {
                    cameraSelect.innerHTML = '<option value="">No se encontraron camaras</option>';
                    if (cameraListInfo) cameraListInfo.textContent = 'No se detectaron camaras disponibles.';
                    return;
                }
                cameraList.forEach(function (camera, index) {
                    const option = document.createElement('option');
                    option.value = camera.id;
                    option.textContent = camera.label || ('Camara ' + (index + 1));
                    cameraSelect.appendChild(option);
                });
                if (cameraListInfo) cameraListInfo.textContent = `${cameraList.length} camara(s) detectada(s).`;
            } catch (_) {
                cameraSelect.innerHTML = '<option value="">No fue posible listar camaras</option>';
                if (cameraListInfo) cameraListInfo.textContent = 'No fue posible obtener la lista de camaras.';
            }
        }

        if (consultarSiatBtn) {
            consultarSiatBtn.addEventListener('click', function () {
                if (!pendingQrUrl) {
                    cameraStatus.textContent = 'Primero escanea un QR valido.';
                    return;
                }
                scrapeFromQrUrl(pendingQrUrl);
            });
        }

        if (addDetailRowBtn) {
            addDetailRowBtn.addEventListener('click', function () {
                addDetailRow();
            });
        }

        detailsBody.addEventListener('input', function (e) {
            if (e.target.classList.contains('detail-cantidad') || e.target.classList.contains('detail-precio')) {
                calculateTotals();
            }
        });

        detailsBody.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-detail-row');
            if (!btn) return;
            if (detailsBody.querySelectorAll('.detail-row').length === 1) return;
            btn.closest('.detail-row').remove();
            rebuildIndexes();
            calculateTotals();
        });

        rebuildIndexes();
        calculateTotals();
        syncDriverByVehicle();
        syncKilometrajeByVehicle(false);

        form.addEventListener('submit', function () {
            showLoader();
            if (fechaInput.value && fechaInput.value.includes('T')) {
                fechaInput.value = fechaInput.value.replace('T', ' ');
            }
        });

        if (vehicleInput) {
            vehicleInput.addEventListener('change', function () {
                syncDriverByVehicle();
                syncKilometrajeByVehicle(true);
            });
        }
        if (driverInput) {
            driverInput.addEventListener('change', syncVehicleByDriver);
        }
        if (fechaInput) {
            fechaInput.addEventListener('change', function () {
                if (vehicleInput && vehicleInput.value) {
                    syncDriverByVehicle();
                } else if (driverInput && driverInput.value) {
                    syncVehicleByDriver();
                }
            });
        }

        loadCameraOptions();

        if (activarCamaraBtn && html5QrCode) {
            activarCamaraBtn.addEventListener('click', async function () {
                try {
                    if (isCameraRunning) {
                        await stopCameraIfRunning();
                        cameraStatus.textContent = 'Camara desactivada.';
                        return;
                    }

                    await stopCameraIfRunning();
                    cameraStatus.textContent = 'Iniciando camara para escaneo QR...';
                    isHandlingDecode = false;

                    const scannerConfig = {
                        fps: 20,
                        qrbox: { width: 280, height: 280 },
                        experimentalFeatures: { useBarCodeDetectorIfSupported: true }
                    };

                    if (window.Html5QrcodeSupportedFormats) {
                        scannerConfig.formatsToSupport = [Html5QrcodeSupportedFormats.QR_CODE];
                    }

                    let selectedCamera = cameraSelect ? cameraSelect.value : '';
                    if (!selectedCamera && cameraList.length === 0) {
                        await loadCameraOptions();
                        selectedCamera = cameraSelect ? cameraSelect.value : '';
                    }

                    await html5QrCode.start(
                        selectedCamera || { facingMode: 'environment' },
                        scannerConfig,
                        function (decodedText) {
                            if (isHandlingDecode) return;
                            isHandlingDecode = true;
                            handleDecodedQr(decodedText, 'camara');
                            stopCameraIfRunning();
                        },
                        function () {}
                    );

                    isCameraRunning = true;
                    setCameraButtonState(true);
                    cameraStatus.textContent = 'Camara activa. Apunta al QR de la factura.';
                } catch (_) {
                    setCameraButtonState(false);
                    cameraStatus.textContent = 'No se pudo activar la camara. Verifica permisos del navegador.';
                }
            });
        }

        if (seleccionarImagenBtn && seleccionarImagenInput && html5QrCode) {
            seleccionarImagenBtn.addEventListener('click', function () {
                seleccionarImagenInput.value = '';
                seleccionarImagenInput.click();
            });

            seleccionarImagenInput.addEventListener('change', async function () {
                const file = seleccionarImagenInput.files && seleccionarImagenInput.files[0];
                if (!file) return;

                try {
                    showLoaderWithMs(15000);
                    seleccionarImagenBtn.disabled = true;
                    qrResult.textContent = 'Analizando imagen...';
                    await stopCameraIfRunning();
                    cameraStatus.textContent = 'Analizando imagen...';
                    
                    let decodedText = null;
                    let decodedFrom = null;

                    // Intentar primero con html5-qrcode (cliente)
                    try {
                        console.log('Intentando decodificar QR con html5-qrcode...');
                        decodedText = await html5QrCode.scanFile(file, true);
                        decodedFrom = 'html5-qrcode (cliente)';
                        console.log('✅ QR decodificado exitosamente con html5-qrcode:', decodedText);
                    } catch (clientError) {
                        console.warn('❌ html5-qrcode falló, intentando con backend:', {
                            name: clientError.name,
                            message: clientError.message,
                            code: clientError.code
                        });
                        
                        // Fallback: intentar con el servidor backend
                        try {
                            console.log('Enviando imagen al servidor para decodificación...');
                            const formData = new FormData();
                            formData.append('image', file);
                            
                            if (!qrDecodeUrl) {
                                throw new Error('No hay endpoint de decodificacion QR configurado.');
                            }

                            const response = await fetch(qrDecodeUrl, {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                                }
                            });

                            if (!response.ok) {
                                const errorData = await response.json();
                                throw new Error(errorData.message || 'Error del servidor');
                            }

                            const data = await response.json();
                            if (data.success && data.data.qr_text) {
                                decodedText = data.data.qr_text;
                                decodedFrom = 'backend (ZXing)';
                                console.log('✅ QR decodificado exitosamente con backend:', decodedText);
                            } else {
                                throw new Error(data.message || 'El servidor no pudo decodificar el QR');
                            }
                        } catch (serverError) {
                            console.error('❌ Backend también falló:', {
                                name: serverError.name,
                                message: serverError.message
                            });
                            throw serverError; // Lanzar error para el catch externo
                        }
                    }

                    if (decodedText) {
                        console.log(`✅ QR decodificado desde: ${decodedFrom}`);
                        await handleDecodedQr(decodedText, 'imagen');
                    }

                } catch (error) {
                    console.error('❌ Error final en decodificación de QR:', {
                        name: error.name,
                        message: error.message,
                        stack: error.stack
                    });
                    qrResult.textContent = 'No se pudo decodificar el QR. Intenta con otra imagen más clara o usa la cámara.';
                    cameraStatus.textContent = 'No se encontro un QR valido en la imagen. Verifica la calidad o usa la cámara.';
                } finally {
                    hideLoader();
                    seleccionarImagenBtn.disabled = false;
                    seleccionarImagenInput.value = '';
                }
            });
        }

        window.addEventListener('beforeunload', function () {
            stopCameraIfRunning();
        });
    });
</script>
@endsection
