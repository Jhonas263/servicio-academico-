@extends('layouts.app')

@section('title', 'Inicio | Servicio Académico')

@section('content')

    <div class="head">
        <div>
            <h1>Resumen escolar</h1>

            <p class="sub">
                Bienvenido, <strong>{{ $user->name }}</strong>
                ({{ $user->nombre_rol }})
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">
                Cerrar sesión
            </button>
        </form>
    </div>

    @if (session('status'))
        <div class="card"
             style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('status') }}
        </div>
    @endif

    @if ($user->esAdministrador())

        <section class="kpis">

            <div class="card kpi">
                <b>{{ $stats['alumnos'] }}</b>
                <span>Alumnos activos en MySQL</span>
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

    @endif

    <section class="card">

        @switch($user->rol)

            @case('superadministrador')

                <h2>Panel de superadministración</h2>

                <p>
                    Administración general del sistema,
                    gestión de privilegios y supervisión
                    de cuentas administrativas.
                </p>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">

                    <a href="{{ route('usuarios.index') }}" class="btn">
                        Usuarios y administradores
                    </a>

                    <a href="{{ route('alumnos') }}" class="btn">
                        Alumnos y Tutores
                    </a>

                    <a href="{{ route('calificaciones') }}" class="btn">
                        Calificaciones y Actas PDF
                    </a>

                    <a href="{{ route('pagos') }}" class="btn">
                        Control de Pagos
                    </a>

                </div>

                @break

            @case('administrador')

                <h2>Panel de administración general</h2>

                <p>
                    Gestión de expedientes, evaluación académica,
                    recaudación escolar y usuarios autorizados.
                </p>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">

                    <a href="{{ route('usuarios.index') }}" class="btn">
                        Usuarios y roles
                    </a>

                    <a href="{{ route('alumnos') }}" class="btn">
                        Gestionar Alumnos y Tutores
                    </a>

                    <a href="{{ route('calificaciones') }}" class="btn">
                        Calificaciones y Actas PDF
                    </a>

                    <a href="{{ route('pagos') }}" class="btn">
                        Control de Pagos
                    </a>

                </div>

                @break

            @case('secretaria')

                <h2>Panel de secretaría escolar</h2>

                <p>
                    Alta de expedientes de alumnos,
                    documentación digital y vinculación de tutores.
                </p>

                <a href="{{ route('alumnos') }}" class="btn">
                    Ir a Alumnos
                </a>

                <a href="{{ route('grupos') }}" class="btn">
                    Ir a Grupos
                </a>

                @break

            @case('docente')

                <h2>Panel docente</h2>

                <p>
                    Captura de parciales, cálculo de promedios
                    y emisión de actas en PDF.
                </p>

                <a href="{{ route('calificaciones') }}" class="btn">
                    Capturar y Consultar Calificaciones
                </a>

                @break

            @case('cajero')

                <h2>Panel de caja escolar</h2>

                <p>
                    Registro de pagos, estado de cuenta
                    y emisión de fichas de cobro en PDF.
                </p>

                <a href="{{ route('pagos') }}" class="btn">
                    Ir a Control de Pagos
                </a>

                @break

            @case('tutor')

                <h2>Panel de padres de familia</h2>

                <p>
                    Espacio destinado a la consulta de información
                    académica y financiera de los alumnos vinculados.
                </p>

                <p>Funciones de consulta pendientes de habilitar.</p>

                @break

            @case('alumno')

                <h2>Panel del alumno</h2>

                <p>
                    Espacio destinado a la consulta de información
                    académica personal.
                </p>

                <p>Funciones de consulta pendientes de habilitar.</p>

                @break

            @case('direccion')

                <h2>Panel de dirección escolar</h2>

                <p>
                    Espacio destinado a la supervisión académica
                    y consulta de reportes institucionales.
                </p>

                <p>Funciones de consulta pendientes de habilitar.</p>

                @break

            @case('rh')

                <h2>Panel de recursos humanos</h2>

                <p>
                    Espacio destinado a la gestión del personal
                    de la institución.
                </p>

                <p>Funciones de gestión pendientes de habilitar.</p>

                @break

            @default

                <h2>Bienvenido al sistema</h2>

                <p>
                    No tienes módulos asignados.
                    Contacta con el administrador.
                </p>

        @endswitch

    </section>

@endsection
