@extends('layouts.app')

@section('title', 'Calificaciones | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Captura y Seguimiento de Calificaciones</h1>
            <p class="sub">Evaluación por grupo, materia y cálculo automático de promedios.</p>
        </div>
    </div>

    @if (session('exito'))
        <div class="card" style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('exito') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card" style="border-left: 4px solid var(--bad); color: var(--bad);">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Selector de Grupo y Materia --}}
    <section class="card">
        <form action="{{ route('calificaciones') }}" method="GET" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
            <label style="flex: 1; min-width: 260px;">
                <strong>Seleccionar Grupo y Asignatura:</strong>
                <select name="grupo_materia_id" onchange="this.form.submit()" style="width: 100%; margin-top: 6px;">
                    @forelse ($asignaciones as $asig)
                        <option value="{{ $asig->grupo_materia_id }}" {{ ($asignacionActual?->grupo_materia_id == $asig->grupo_materia_id) ? 'selected' : '' }}>
                            {{ $asig->grado }}° {{ $asig->nombre_grupo }} — {{ $asig->clave }}: {{ $asig->materia_nombre }} (Prof. {{ $asig->docente_nombre }} {{ $asig->docente_apellidos }})
                        </option>
                    @empty
                        <option value="">No hay materias asignadas a grupos</option>
                    @endforelse
                </select>
            </label>
            <button type="submit" class="btn">Cargar Lista</button>
        </form>
    </section>

    {{-- Tabla Masiva de Captura y Seguimiento --}}
    @if ($asignacionActual)
        <section class="card tw">
            <div class="head" style="margin-bottom: 15px;">
                <div>
                    <h2>{{ $asignacionActual->materia_nombre }} ({{ $asignacionActual->grado }}° {{ $asignacionActual->nombre_grupo }})</h2>
                    <small style="color: var(--muted);">Docente titular: {{ $asignacionActual->docente_nombre }} {{ $asignacionActual->docente_apellidos }}</small>
                </div>
            </div>

            <form action="{{ route('calificaciones.store') }}" method="POST">
                @csrf
                <input type="hidden" name="grupo_materia_id" value="{{ $asignacionActual->grupo_materia_id }}">

                <table>
                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Alumno</th>
                            <th style="width: 110px;">Parcial 1</th>
                            <th style="width: 110px;">Parcial 2</th>
                            <th style="width: 110px;">Final</th>
                            <th>Promedio</th>
                            <th>Estatus</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumnosInscritos as $fila)
                            <tr>
                                <td><strong>{{ $fila->alumno->matricula }}</strong></td>
                                <td>{{ $fila->alumno->nombres }} {{ $fila->alumno->apellido_paterno }} {{ $fila->alumno->apellido_materno }}</td>
                                <td>
                                    <input type="number" step="0.1" min="0" max="10" name="notas[{{ $fila->inscripcion_id }}][p1]" value="{{ $fila->p1 }}" placeholder="0.0" style="width: 90px;">
                                </td>
                                <td>
                                    <input type="number" step="0.1" min="0" max="10" name="notas[{{ $fila->inscripcion_id }}][p2]" value="{{ $fila->p2 }}" placeholder="0.0" style="width: 90px;">
                                </td>
                                <td>
                                    <input type="number" step="0.1" min="0" max="10" name="notas[{{ $fila->inscripcion_id }}][final]" value="{{ $fila->final }}" placeholder="0.0" style="width: 90px;">
                                </td>
                                <td>
                                    <strong>{{ $fila->promedio !== null ? number_format($fila->promedio, 1) : '—' }}</strong>
                                </td>
                                <td>
                                    @if ($fila->estatus_academico === 'Aprobado')
                                        <span class="st Activo">Aprobado</span>
                                    @elseif ($fila->estatus_academico === 'Reprobado')
                                        <span class="st Vencido">Reprobado</span>
                                    @else
                                        <span style="color: var(--muted);">Sin evaluar</span>
                                    @endif
                                </td>
                                <td>
                                    <input type="text" name="notas[{{ $fila->inscripcion_id }}][observaciones]" value="{{ $fila->observaciones }}" placeholder="Nota opcional..." style="width: 100%; min-width: 160px;">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--muted);">No hay alumnos inscritos activos en este grupo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($alumnosInscritos->isNotEmpty())
                    <div style="margin-top: 20px; text-align: right;">
                        <button type="submit" class="btn p">Guardar Calificaciones del Grupo</button>
                    </div>
                @endif
            </form>
        </section>
    @endif
@endsection
