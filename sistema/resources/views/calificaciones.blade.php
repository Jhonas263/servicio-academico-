@extends('layouts.app')

@section('title', 'Calificaciones | Servicio Académico')

@section('content')
    <style>
        @media print {
            .no-print { display: none !important; }
            .card { border: none !important; padding: 0 !important; box-shadow: none !important; }
            input[type="number"], input[type="text"] {
                border: none !important;
                background: transparent !important;
                padding: 0 !important;
                width: auto !important;
            }
        }
    </style>

    <div class="head">
        <div>
            <h1>Captura y Seguimiento de Calificaciones</h1>
            <p class="sub">Evaluación por grupo, materia y cálculo automático de promedios.</p>
        </div>
        @if ($asignacionActual)
            <button type="button" onclick="window.print()" class="btn no-print">
                🖨️ Imprimir / Guardar Acta PDF
            </button>
        @endif
    </div>

    @if (session('exito'))
        <div class="card no-print" style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('exito') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card no-print" style="border-left: 4px solid var(--bad); color: var(--bad);">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Selector de Grupo y Materia --}}
    <section class="card no-print">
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

    {{-- Inscripción Rápida de Alumnos al Grupo --}}
    @if (auth()->user()->rol === 'administrador' && $asignacionActual && $alumnosDisponibles->isNotEmpty())
        <section class="card no-print">
            <form action="{{ route('calificaciones.inscribir') }}" method="POST" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                @csrf
                <input type="hidden" name="grupo_id" value="{{ $asignacionActual->grupo_id }}">
                <input type="hidden" name="grupo_materia_id" value="{{ $asignacionActual->grupo_materia_id }}">
                <label style="flex: 1; min-width: 260px;">
                    <strong>Inscribir alumno existente al grupo {{ $asignacionActual->grado }}° {{ $asignacionActual->nombre_grupo }}:</strong>
                    <select name="alumno_id" required style="width: 100%; margin-top: 6px;">
                        <option value="">-- Selecciona un alumno disponible --</option>
                        @foreach ($alumnosDisponibles as $disp)
                            <option value="{{ $disp->id }}">
                                {{ $disp->matricula }} — {{ $disp->nombres }} {{ $disp->apellido_paterno }} {{ $disp->apellido_materno }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn">➕ Agregar al Salón</button>
            </form>
        </section>
    @endif

    {{-- Tabla Masiva de Captura y Acta Oficial --}}
    @if ($asignacionActual)
        <section class="card tw">
            <div class="head" style="margin-bottom: 15px;">
                <div>
                    <h2>Acta de Evaluación: {{ $asignacionActual->materia_nombre }} ({{ $asignacionActual->grado }}° {{ $asignacionActual->nombre_grupo }})</h2>
                    <small style="color: var(--muted);">Docente titular: {{ $asignacionActual->docente_nombre }} {{ $asignacionActual->docente_apellidos }} | Fecha de emisión: {{ now()->format('d/m/Y') }}</small>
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
                                    <input type="text" name="notas[{{ $fila->inscripcion_id }}][observaciones]" value="{{ $fila->observaciones }}" placeholder="Sin observaciones" style="width: 100%; min-width: 160px;">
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
                    <div class="no-print" style="margin-top: 20px; text-align: right;">
                        <button type="submit" class="btn p">Guardar Calificaciones del Grupo</button>
                    </div>
                @endif
            </form>
        </section>
    @endif
@endsection
