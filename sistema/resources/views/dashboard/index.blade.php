@extends('layouts.app')

@section('title', 'Inicio | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Resumen escolar</h1>
            <p class="sub">Bienvenido, <strong>{{ $user->name }}</strong> ({{ ucfirst($user->rol) }})</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">Cerrar sesión</button>
        </form>
    </div>

    @if (session('status'))
        <div class="card" style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('status') }}
        </div>
    @endif

    <section class="kpis">
        <div class="card kpi">
            <b>{{ $stats['alumnos'] }}</b>
            <span>Alumnos activos en el sistema</span>
        </div>
        <div class="card kpi">
            <b>{{ $stats['docentes'] }}</b>
            <span>Docentes registrados</span>
        </div>
        <div class="card kpi">
            <b>{{ $stats['grupos'] }}</b>
            <span>Grupos abiertos</span>
        </div>
        <div class="card kpi">
            <b>{{ $stats['materias'] }}</b>
            <span>Materias activas</span>
        </div>
    </section>

    <section class="card">
        @switch($user->rol)
            @case('administrador')
                <h2>Panel de administración general</h2>
                <p>Control total del sistema: expedientes con tutores, evaluación académica y recaudación escolar.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                    <a href="{{ route('alumnos') }}" class="btn">Gestionar Alumnos y Tutores</a>
                    <a href="{{ route('constancias.index') }}" class="btn">Generar Constancias</a>
                    <a href="{{ route('calificaciones') }}" class="btn">Calificaciones y Actas PDF</a>
                    <a href="{{ route('pagos') }}" class="btn">Control de Pagos</a>
                </div>
                @break

            @case('secretaria')
                <h2>Panel de secretaría escolar</h2>
                <p>Alta de expedientes de alumnos, documentación digital y vinculación de tutores.</p>
                <a href="{{ route('alumnos') }}" class="btn">Ir a Alumnos</a>
                @break

            @case('docente')
                <h2>Panel docente</h2>
                <p>Captura de parciales, cálculo de promedios y emisión de actas en PDF.</p>
                <a href="{{ route('calificaciones') }}" class="btn">Capturar y Consultar Calificaciones</a>
                @break

            @case('cajero')
                <h2>Panel de caja escolar</h2>
                <p>Registro de pagos, estado de cuenta y emisión de fichas de cobro en PDF.</p>
                <a href="{{ route('pagos') }}" class="btn">Ir a Control de Pagos</a>
                @break
        @endswitch
    </section>
@endsection
