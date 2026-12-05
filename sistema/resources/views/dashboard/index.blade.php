@extends('layouts.app')

@section('title', 'Inicio | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Panel de Control Académico</h1>
            <p class="sub">Bienvenido, <strong>{{ auth()->user()->name }}</strong> • Resumen operativo en tiempo real.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn s" style="color: var(--bad); border-color: var(--bad);">Cerrar sesión</button>
        </form>
    </div>

    @switch($rol)
        @case('docente')
            <section class="card">
                <h2>Panel Docente</h2>
                <p>Captura de parciales, cálculo de promedios y emisión de actas oficiales en PDF.</p>
                <a href="{{ route('calificaciones') }}" class="btn p">Capturar y Consultar Calificaciones →</a>
            </section>
            @break

        @case('cajero')
            <section class="card">
                <h2>Panel de Caja Escolar</h2>
                <p>Control de colegiaturas, cobro de adeudos pendientes y emisión de fichas de pago.</p>
                <a href="{{ route('pagos') }}" class="btn p">Ir a Control de Pagos →</a>
            </section>
            @break

        @case('secretaria')
            <section class="card">
                <h2>Panel de Control Escolar</h2>
                <p>Alta de alumnos, expedientes digitales, registro de tutores y consulta de grupos.</p>
                <a href="{{ route('alumnos') }}" class="btn p">Gestionar Alumnos y Tutores →</a>
            </section>
            @break

        @default
            {{-- Resumen Escolar Real desde MySQL --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h2 style="margin: 0; font-size: 18px;">Resumen escolar</h2>
                <small style="color: var(--ok); font-weight: 600;">● Conectado a MySQL en vivo</small>
            </div>

            <section class="kpis" style="margin-bottom: 28px;">
                <div class="card kpi">
                    <b>{{ $stats['alumnos_activos'] }}</b>
                    <span>Alumnos activos registrados</span>
                </div>
                <div class="card kpi">
                    <b style="color: var(--ok);">{{ $stats['docentes_activos'] }}</b>
                    <span>Docentes titulares activos</span>
                </div>
                <div class="card kpi">
                    <b style="color: var(--warn);">{{ $stats['pagos_pendientes'] }}</b>
                    <span>Pagos pendientes por revisar</span>
                </div>
                <div class="card kpi">
                    <b style="color: var(--brand);">${{ number_format($stats['total_recaudado'], 2) }}</b>
                    <span>Ingresos recaudados</span>
                </div>
            </section>

            {{-- Accesos Rápidos Completos (Cuadrícula 3x2 simétrica) --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h2 style="margin: 0; font-size: 18px;">Accesos rápidos</h2>
                <small style="color: var(--muted);">Selecciona un módulo operativo</small>
            </div>

            <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                <div class="card">
                    <span class="st Activo" style="margin-bottom: 10px; display: inline-block;">01</span>
                    <h3>Alumnos y Tutores</h3>
                    <p style="color: var(--muted); font-size: 14px;">Alta de estudiantes, expedientes PDF, fotografías y contacto familiar.</p>
                    <a href="{{ route('alumnos') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Consultar alumnos →</a>
                </div>

                <div class="card">
                    <span class="st Activo" style="margin-bottom: 10px; display: inline-block;">02</span>
                    <h3>Calificaciones y Actas</h3>
                    <p style="color: var(--muted); font-size: 14px;">Captura de parciales, promedios automáticos e impresión de actas PDF.</p>
                    <a href="{{ route('calificaciones') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Capturar calificaciones →</a>
                </div>

                <div class="card">
                    <span class="st Activo" style="margin-bottom: 10px; display: inline-block;">03</span>
                    <h3>Control de Pagos</h3>
                    <p style="color: var(--muted); font-size: 14px;">Registro de colegiaturas, liquidación de adeudos y fichas de cobro PDF.</p>
                    <a href="{{ route('pagos') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Consultar pagos →</a>
                </div>

                <div class="card">
                    <span class="st Pendiente" style="margin-bottom: 10px; display: inline-block;">04</span>
                    <h3>Docentes</h3>
                    <p style="color: var(--muted); font-size: 14px;">Consulta el personal docente y sus asignaciones académicas.</p>
                    <a href="{{ route('docentes') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Ver docentes →</a>
                </div>

                <div class="card">
                    <span class="st Pendiente" style="margin-bottom: 10px; display: inline-block;">05</span>
                    <h3>Grupos</h3>
                    <p style="color: var(--muted); font-size: 14px;">Revisa la organización de grados, salones y ciclos escolares.</p>
                    <a href="{{ route('grupos') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Consultar grupos →</a>
                </div>

                <div class="card">
                    <span class="st Pendiente" style="margin-bottom: 10px; display: inline-block;">06</span>
                    <h3>Materias</h3>
                    <p style="color: var(--muted); font-size: 14px;">Visualiza el catálogo de asignaturas y planes de estudio.</p>
                    <a href="{{ route('materias') }}" style="font-weight: 600; color: var(--brand); text-decoration: none;">Ver materias →</a>
                </div>
            </section>
    @endswitch
@endsection
