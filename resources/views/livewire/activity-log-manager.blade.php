<div>
    <div class="page-title mb-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">
            <i class="fas fa-history me-2 text-primary"></i>Bitacora de Actividades
        </h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if($logs->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th>Accion</th>
                                <th>Modelo</th>
                                <th>Registro</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr>
                                    <td>{{ optional($log->fecha)->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td>{{ $log->user->name ?? 'Sistema' }}</td>
                                    <td>{{ $log->action }}</td>
                                    <td>{{ $log->model }}</td>
                                    <td>#{{ $log->record_id }}</td>
                                    <td>{{ $log->ip_address ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-history fa-3x mb-3 opacity-25"></i>
                    <h5>No hay actividades registradas</h5>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
</div>

