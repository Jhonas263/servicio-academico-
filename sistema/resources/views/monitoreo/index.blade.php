@extends('layouts.app')

@section('title', 'Monitoreo y Analítica | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Monitoreo del Sistema y Analítica de Accesos</h1>
            <p class="sub">Supervisión en tiempo real del servidor DigitalOcean, uso de recursos y bitácora de seguridad</p>
        </div>
        <span class="role-badge" style="background:#dcfce7; color:#166534; padding:8px 14px;">● Servidor en Línea (Ubuntu 24.04)</span>
    </div>

    <section class="kpis">
        <div class="card kpi">
            <b>{{ $ramUsadaMb }} / {{ $ramTotalMb }} MB</b>
            <span>Memoria RAM en uso ({{ $ramPorcentaje }}%)</span>
        </div>
        <div class="card kpi">
            <b>{{ $cpuLoad }}</b>
            <span>Carga promedio CPU (1 min)</span>
        </div>
        <div class="card kpi">
            <b>{{ $discoLibreGb }} / {{ $discoTotalGb }} GB</b>
            <span>Almacenamiento libre en Droplet</span>
        </div>
        <div class="card kpi">
            <b>{{ $metricas['usuarios_activos'] }} ({{ $metricas['usuarios_2fa'] }} con 2FA)</b>
            <span>Usuarios activos en plataforma</span>
        </div>
    </section>

    <section class="kpis">
        <div class="card kpi">
            <b style="color:#166534;">{{ $metricas['logins_exitosos'] }}</b>
            <span>Inicios de sesión exitosos</span>
        </div>
        <div class="card kpi">
            <b style="color:#b91c1c;">{{ $metricas['logins_fallidos'] }}</b>
            <span>Intentos de acceso fallidos</span>
        </div>
        <div class="card kpi">
            <b>{{ $metricas['alumnos_activos'] }}</b>
            <span>Expedientes activos en MySQL</span>
        </div>
        <div class="card kpi">
            <b>PHP {{ PHP_VERSION }}</b>
            <span>Motor Laravel {{ app()->version() }}</span>
        </div>
    </section>

    <section class="card" style="margin-bottom:20px;">
        <h2>Distribución de Usuarios por Rol</h2>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:10px;">
            @foreach($roles as $r)
                <div style="background:#f1f5f9; padding:10px 16px; border-radius:8px; border-left:4px solid #123b50;">
                    <strong>{{ ucfirst($r->rol) }}:</strong> {{ $r->total }} usuario(s)
                </div>
            @endforeach
        </div>
    </section>

    <section class="card" style="margin-bottom:20px;">
        <h2>Bitácora de Auditoría de Accesos (Login / Logout / Alertas)</h2>
        <div style="overflow-x:auto; margin-top:10px;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:2px solid #e2e8f0;">
                        <th style="padding:10px;">Fecha y Hora</th>
                        <th style="padding:10px;">Evento</th>
                        <th style="padding:10px;">Correo</th>
                        <th style="padding:10px;">Dirección IP</th>
                        <th style="padding:10px;">Navegador / Cliente</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bitacora as $log)
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:10px;">{{ $log->created_at }}</td>
                            <td style="padding:10px;">
                                @if($log->evento === 'Login Exitoso')
                                    <span style="background:#dcfce7; color:#166534; padding:4px 8px; border-radius:6px; font-weight:bold;">{{ $log->evento }}</span>
                                @elseif($log->evento === 'Intento Fallido')
                                    <span style="background:#fee2e2; color:#991b1b; padding:4px 8px; border-radius:6px; font-weight:bold;">{{ $log->evento }}</span>
                                @else
                                    <span style="background:#e2e8f0; color:#334155; padding:4px 8px; border-radius:6px;">{{ $log->evento }}</span>
                                @endif
                            </td>
                            <td style="padding:10px;">{{ $log->email }}</td>
                            <td style="padding:10px;"><code>{{ $log->ip_address }}</code></td>
                            <td style="padding:10px; font-size:0.85em; color:#64748b;">{{ \Illuminate\Support\Str::limit($log->user_agent, 55) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:12px; text-align:center; color:#64748b;">Aún no hay eventos registrados. Cierra sesión e inicia de nuevo para ver la auditoría en vivo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <h2>Últimos Registros del Log de Aplicación (laravel.log)</h2>
        <pre style="background:#0f172a; color:#38bdf8; padding:14px; border-radius:8px; overflow-x:auto; font-size:0.82em; margin-top:10px;">{{ $ultimosLogs }}</pre>
    </section>
@endsection
