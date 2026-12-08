@extends('layouts.app')

@section('title', 'Detalles del grupo escolar')

@section('content')

@php
    $ocupados = $grupo->inscripcionesActivas()->count();

    $disponibles = $grupo->capacidad === null
        ? null
        : max(0, $grupo->capacidad - $ocupados);
@endphp

<section class="directory-page">

    <div class="head page-intro">

        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>

            <h1>Grupo {{ $grupo->nombre_completo }}</h1>

            <p class="sub">
                Ciclo escolar {{ $grupo->cicloEscolar->nombre }}
            </p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @if($grupo->cicloEscolar->estaVigente() && $grupo->tieneCupo())

            <a href="{{ route('inscripciones.create', $grupo) }}" class="btn p">

                + Inscribir alumno

            </a>

            @endif
            <a href="{{ route('grupos.edit', $grupo) }}"
               class="btn p">
                Editar grupo
            </a>

            <a href="{{ route('grupos') }}" class="btn">
                Volver
            </a>

        </div>

    </div>
    @if(session('exito'))

    <div class="card"
         style="padding:15px; color:#166534; margin-bottom:15px;">

        {{ session('exito') }}

    </div>

@endif

@if($errors->any())

    <div class="card"
         style="padding:15px; color:#b91c1c; margin-bottom:15px;">

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>

@endif
    <div class="directory-summary">

        <div class="summary-tile">
            <span>Inscripciones activas</span>
            <strong>{{ $ocupados }}</strong>
        </div>

        <div class="summary-tile">
            <span>Capacidad máxima</span>
            <strong>{{ $grupo->capacidad ?? 'Sin límite' }}</strong>
        </div>

        <div class="summary-tile">
            <span>Lugares disponibles</span>
            <strong>{{ $disponibles ?? 'Sin límite' }}</strong>
        </div>

    </div>

    <div class="card directory-card"
         style="margin-bottom:20px;">

        <h2>Información académica</h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:20px; margin-top:20px;">

            <div>
                <p class="sub">Ciclo escolar</p>
                <strong>{{ $grupo->cicloEscolar->nombre }}</strong>
            </div>

            <div>
                <p class="sub">Grado</p>
                <strong>{{ $grupo->grado }}°</strong>
            </div>

            <div>
                <p class="sub">Grupo</p>
                <strong>{{ $grupo->nombre_grupo }}</strong>
            </div>

            <div>
                <p class="sub">Vigencia del ciclo</p>

                <strong style="color:{{ $grupo->cicloEscolar->estaVigente() ? '#166534' : '#64748b' }};">

                    {{ $grupo->cicloEscolar->estaVigente() ? 'Vigente' : 'No vigente' }}

                </strong>
            </div>

        </div>

    </div>

    <div class="card directory-card"
         style="margin-bottom:20px;">

        <h2>Alumnos inscritos</h2>

        <p class="sub" style="margin-bottom:20px;">
            Historial de inscripciones del grupo.
        </p>

        <div style="overflow-x:auto;">

            <table class="tabla-grupo">

                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre del alumno</th>
                        <th>Fecha de inscripción</th>
                        <th>Estado del alumno</th>
                        <th>Estado de inscripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inscripciones as $inscripcion)

                        <tr>

                            <td>
                                {{ $inscripcion->alumno->matricula }}
                            </td>

                            <td>
                                {{ $inscripcion->alumno->nombres }}
                                {{ $inscripcion->alumno->apellido_paterno }}
                                {{ $inscripcion->alumno->apellido_materno }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Carbon::parse($inscripcion->fecha_inscripcion)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $inscripcion->alumno->estatus }}
                            </td>

                            <td>
                                <span style="font-weight:600; color:{{ $inscripcion->estatus === 'Activa' ? '#166534' : '#64748b' }};">

                                    {{ $inscripcion->estatus }}

                                </span>
                            </td>
                            <td>

                            @if($inscripcion->estaActiva())

                                <form method="POST"
                                      action="{{ route('inscripciones.baja', [$grupo, $inscripcion]) }}"
                                      onsubmit="return confirm('¿Deseas dar de baja esta inscripción? Se conservará su historial académico y financiero.')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn" style="color:#b91c1c; border-color:#b91c1c;">Dar de baja </button>

                                </form>

                            @else

                                <span style="color:#64748b;">
                                    Sin acciones
                                </span>

                            @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                style="text-align:center; padding:25px;">

                                No hay alumnos inscritos en este grupo.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px;">
            {{ $inscripciones->links() }}
        </div>

    </div>

    <div class="card directory-card"
         style="margin-bottom:20px;">

        <h2>Docentes asignados</h2>

        <div style="overflow-x:auto; margin-top:15px;">

            <table class="tabla-grupo">

                <thead>
                    <tr>
                        <th>Número de empleado</th>
                        <th>Docente</th>
                        <th>Tipo de asignación</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($grupo->docentes as $docente)

                        <tr>
                            <td>{{ $docente->numero_empleado }}</td>

                            <td>
                                {{ $docente->nombres }}
                                {{ $docente->apellidos }}
                            </td>

                            <td>
                                {{ $docente->pivot->tipo_asignacion ?? 'Sin especificar' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3">
                                No hay docentes asignados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="card directory-card">

        <h2>Materias asignadas</h2>

        <div style="overflow-x:auto; margin-top:15px;">

            <table class="tabla-grupo">

                <thead>
                    <tr>
                        <th>Clave</th>
                        <th>Materia</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($grupo->materias as $materia)

                        <tr>
                            <td>{{ $materia->clave }}</td>

                            <td>{{ $materia->nombre }}</td>

                            <td>
                                {{ $materia->activa ? 'Activa' : 'Inactiva' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3">
                                No hay materias asignadas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

<style>
    .tabla-grupo {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .tabla-grupo th,
    .tabla-grupo td {
        text-align: left;
        padding: 14px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabla-grupo th {
        background: #f1f5f9;
        color: #334155;
        white-space: nowrap;
    }
</style>

@endsection
