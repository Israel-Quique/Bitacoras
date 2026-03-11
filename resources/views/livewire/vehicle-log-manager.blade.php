<div>
    <style>
        #vehicle-location-map { height: 360px; border-radius: 8px; }
        #vehicleLocationPickerModal .modal-dialog { max-width: 900px; }
    </style>

    <div class="page-title mb-4 d-flex justify-content-between align-items-center gap-2">
        <h1 class="h3 mb-0">
            <i class="fas fa-book me-2 text-primary"></i>Bitacora de Vehiculos
        </h1>
        @if (!$showForm)
            <button type="button" wire:click="create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nueva bitacora de vehiculo
            </button>
        @endif
    </div>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($showForm)
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                {{ $isEdit ? 'Editar Registro de Bitacora' : 'Nuevo Registro de Bitacora' }}
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="vehicles_id" class="form-label fw-bold">Vehiculo <span class="text-danger">*</span></label>
                            <select id="vehicles_id" wire:model.live="vehicles_id" wire:change="onVehicleChanged($event.target.value)" class="form-select @error('vehicles_id') is-invalid @enderror" required>
                                <option value="">Seleccionar vehiculo...</option>
                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" data-km-actual="{{ $vehicle->kilometraje_actual ?? '' }}">{{ $vehicle->placa }}</option>
                                @endforeach
                            </select>
                            @error('vehicles_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="drivers_id" class="form-label fw-bold">Conductor</label>
                            <select id="drivers_id" wire:model="drivers_id" class="form-select">
                                <option value="">Sin conductor</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="fecha" class="form-label fw-bold">Fecha <span class="text-danger">*</span></label>
                            <input type="date" id="fecha" wire:model="fecha" class="form-control @error('fecha') is-invalid @enderror" required>
                            @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="kilometraje_salida" class="form-label fw-bold">Km Salida <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" id="kilometraje_salida" wire:model="kilometraje_salida" class="form-control @error('kilometraje_salida') is-invalid @enderror" required>
                            @error('kilometraje_salida') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="kilometraje_llegada" class="form-label fw-bold">Km Llegada</label>
                            <input type="number" step="0.01" id="kilometraje_llegada" wire:model="kilometraje_llegada" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="recorrido_inicio" class="form-label fw-bold">Recorrido Inicio <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="recorrido_inicio" wire:model="recorrido_inicio" class="form-control @error('recorrido_inicio') is-invalid @enderror" required>
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary vehicle-location-picker-btn"
                                    data-target-input="recorrido_inicio"
                                    data-target-lat="latitud_inicio_vehicle"
                                    data-target-lng="logitud_inicio_vehicle"
                                >
                                    <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                </button>
                            </div>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <input id="latitud_inicio_vehicle" type="text" wire:model.live="latitud_inicio" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                </div>
                                <div class="col-6">
                                    <input id="logitud_inicio_vehicle" type="text" wire:model.live="logitud_inicio" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                </div>
                            </div>
                            @error('recorrido_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="recorrido_destino" class="form-label fw-bold">Recorrido Destino <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="recorrido_destino" wire:model="recorrido_destino" class="form-control @error('recorrido_destino') is-invalid @enderror" required>
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary vehicle-location-picker-btn"
                                    data-target-input="recorrido_destino"
                                    data-target-lat="latitud_destino_vehicle"
                                    data-target-lng="logitud_destino_vehicle"
                                >
                                    <i class="fas fa-map-marker-alt me-1"></i>Elegir en mapa
                                </button>
                            </div>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <input id="latitud_destino_vehicle" type="text" wire:model.live="latitud_destino" class="form-control form-control-sm bg-light" placeholder="Latitud" readonly>
                                </div>
                                <div class="col-6">
                                    <input id="logitud_destino_vehicle" type="text" wire:model.live="logitud_destino" class="form-control form-control-sm bg-light" placeholder="Longitud" readonly>
                                </div>
                            </div>
                            @error('recorrido_destino') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6 d-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="abastecimiento" wire:model="abastecimiento_combustible">
                                <label class="form-check-label" for="abastecimiento">
                                    Abastecimiento combustible?
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>{{ $isEdit ? 'Actualizar' : 'Guardar' }}
                        </button>
                        <button type="button" wire:click="cancelForm" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver al listado
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body p-0">
                @if($logs->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Vehiculo</th>
                                    <th>Conductor</th>
                                    <th>Fecha</th>
                                    <th class="text-right">Km Salida</th>
                                    <th class="text-right">Km Llegada</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $log)
                                    <tr>
                                        <td>{{ $log->vehicle?->placa ?? 'N/A' }}</td>
                                        <td>{{ $log->driver?->nombre ?? 'N/A' }}</td>
                                        <td>{{ optional($log->fecha)->format('d/m/Y') }}</td>
                                        <td class="text-right">{{ $log->kilometraje_salida }}</td>
                                        <td class="text-right">{{ $log->kilometraje_llegada ?? '-' }}</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                @if(auth()->user()?->role !== 'conductor')
                                                <button wire:click="edit({{ $log->id }})" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button wire:click="delete({{ $log->id }})" onclick="return confirm('Confirmar?')" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="fas fa-book fa-3x mb-3 opacity-25"></i>
                        <h5>Sin registros en la bitacora</h5>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    @endif

    <div class="modal fade" id="vehicleLocationPickerModal" tabindex="-1" aria-labelledby="vehicleLocationPickerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vehicleLocationPickerLabel">
                        <i class="fas fa-map-marked-alt me-2"></i>Seleccionar ubicacion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-2">Haz clic en el mapa para seleccionar un punto.</p>
                    <div id="vehicle-location-map"></div>
                    <div class="mt-3 small text-muted" id="vehicle-selected-location-preview">Sin ubicacion seleccionada.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="vehicle-confirm-location-btn">Usar ubicacion</button>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        if (!window.__vehicleKmSyncInitialized) {
            window.__vehicleKmSyncInitialized = true;

            const syncKmSalida = () => {
                const vehicleSelect = document.getElementById('vehicles_id');
                const kmSalidaInput = document.getElementById('kilometraje_salida');
                if (!vehicleSelect || !kmSalidaInput) return;

                const selected = vehicleSelect.options[vehicleSelect.selectedIndex];
                if (!selected) return;

                const km = selected.getAttribute('data-km-actual');
                if (km === null || km === '') {
                    kmSalidaInput.value = '';
                } else {
                    kmSalidaInput.value = km;
                }

                kmSalidaInput.dispatchEvent(new Event('input', { bubbles: true }));
                kmSalidaInput.dispatchEvent(new Event('change', { bubbles: true }));
            };

            document.addEventListener('change', function (event) {
                const target = event.target;
                if (!(target instanceof HTMLSelectElement)) return;
                if (target.id !== 'vehicles_id') return;
                syncKmSalida();
            });

            document.addEventListener('livewire:navigated', syncKmSalida);
            document.addEventListener('livewire:initialized', syncKmSalida);
            setTimeout(syncKmSalida, 50);
        }

        if (window.__vehicleMapPickerInitialized) return;
        window.__vehicleMapPickerInitialized = true;
        const BOLIVIA_BOUNDS = L.latLngBounds(
            L.latLng(-22.95, -69.75),
            L.latLng(-9.55, -57.35)
        );

        let map = null;
        let marker = null;
        let selected = null;
        let targetInputId = null;
        let targetLatId = null;
        let targetLngId = null;

        const modalEl = document.getElementById('vehicleLocationPickerModal');
        if (!modalEl) return;

        const previewEl = document.getElementById('vehicle-selected-location-preview');
        const confirmBtn = document.getElementById('vehicle-confirm-location-btn');

        function updatePreview(text) {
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

            const component = window.Livewire ? window.Livewire.find(@js($this->getId())) : null;
            if (!component) return;

            const model =
                input.getAttribute('wire:model') ||
                input.getAttribute('wire:model.live') ||
                input.getAttribute('wire:model.lazy') ||
                input.getAttribute('wire:model.defer');

            if (model) {
                component.set(model, value);
            }
        }

        function pushCoordinatesToLivewire(lat, lng, latInputId, lngInputId) {
            const component = window.Livewire ? window.Livewire.find(@js($this->getId())) : null;
            if (!component) return;

            const latValue = Number.parseFloat(lat);
            const lngValue = Number.parseFloat(lng);
            if (!Number.isFinite(latValue) || !Number.isFinite(lngValue)) return;

            const latMap = {
                latitud_inicio_vehicle: 'latitud_inicio',
                latitud_destino_vehicle: 'latitud_destino',
            };
            const lngMap = {
                logitud_inicio_vehicle: 'logitud_inicio',
                logitud_destino_vehicle: 'logitud_destino',
            };

            if (latInputId && latMap[latInputId]) {
                component.set(latMap[latInputId], latValue);
            }
            if (lngInputId && lngMap[lngInputId]) {
                component.set(lngMap[lngInputId], lngValue);
            }
        }

        function initMap() {
            if (!window.L || map) return;
            map = L.map('vehicle-location-map', {
                maxBounds: BOLIVIA_BOUNDS,
                maxBoundsViscosity: 1.0,
            }).setView([-16.5, -68.15], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            map.fitBounds(BOLIVIA_BOUNDS);

            map.on('click', async function (e) {
                if (!BOLIVIA_BOUNDS.contains(e.latlng)) {
                    updatePreview('Solo se permiten ubicaciones dentro de Bolivia.');
                    return;
                }

                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                if (!marker) marker = L.marker([lat, lng]).addTo(map);
                else marker.setLatLng([lat, lng]);

                updatePreview('Buscando nombre del lugar...');
                const placeName = await reverseGeocode(lat, lng);
                selected = { lat, lng, name: placeName || 'Ubicacion seleccionada (Bolivia)' };
                updatePreview(`${selected.name} (${lat.toFixed(6)}, ${lng.toFixed(6)})`);
            });
        }

        modalEl.addEventListener('shown.bs.modal', function () {
            initMap();
            if (map) setTimeout(() => map.invalidateSize(), 100);
        });

        document.addEventListener('click', function (event) {
            const btn = event.target.closest('.vehicle-location-picker-btn');
            if (!btn) return;

            targetInputId = btn.getAttribute('data-target-input');
            targetLatId = btn.getAttribute('data-target-lat');
            targetLngId = btn.getAttribute('data-target-lng');
            selected = null;
            updatePreview('Sin ubicacion seleccionada.');

            if (marker && map) {
                map.removeLayer(marker);
                marker = null;
            }

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });

        confirmBtn?.addEventListener('click', function () {
            if (!selected || !targetInputId) {
                updatePreview('Selecciona un punto en el mapa primero.');
                return;
            }
            if (!BOLIVIA_BOUNDS.contains(L.latLng(selected.lat, selected.lng))) {
                updatePreview('Solo se permiten ubicaciones dentro de Bolivia.');
                return;
            }

            setInputValue(targetInputId, selected.name);
            if (targetLatId) setInputValue(targetLatId, selected.lat.toFixed(8));
            if (targetLngId) setInputValue(targetLngId, selected.lng.toFixed(8));
            pushCoordinatesToLivewire(selected.lat, selected.lng, targetLatId, targetLngId);

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        });
    })();
</script>
</div>
