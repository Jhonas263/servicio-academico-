
@extends('layouts.app')

@section('title', 'Constancias escolares')

@section('content')

    <div class="head">
        <div>
            <h1>Constancias escolares</h1>
            <p class="sub">
                Consulta y generación de constancias de estudios.
            </p>
        </div>
    </div>

    <section class="card" style="margin-bottom: 20px;">

        <h2>Buscar alumno</h2>

        <form method="GET"
              action="{{ route('constancias.index') }}"
              style="display:flex; gap:10px; flex-wrap:wrap;">

            <input type="search"
                   name="buscar"
                   value="{{ $buscar }}"
                   placeholder="Nombre, apellido o matrícula"
                   maxlength="100"
                   aria-label="Buscar alumno"
                   style="flex:1; min-width:220px; padding:10px;
                          border:1px solid var(--line);
                          border-radius:8px;">

            <button type="submit" class="btn p">
                Buscar
            </button>

            <a href="{{ route('constancias.index') }}"
               class="btn">
                Limpiar
            </a>

        </form>

        @error('buscar')
            <p style="color:#b91c1c;">{{ $message }}</p>
        @enderror

    </section>

    <section class="card">

        <h2>Alumnos con inscripción vigente</h2>

        <p class="sub">
            Registros encontrados: {{ $inscripciones->total() }}
        </p>

        <div style="overflow-x:auto;">

            <table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Alumno</th>
                        <th>Grado y grupo</th>
                        <th>Ciclo escolar</th>
                        <th>Estado</th>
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
                                {{ $inscripcion->grupo->grado }}°
                                {{ $inscripcion->grupo->nombre_grupo }}
                            </td>

                            <td>
                                {{ $inscripcion->grupo->cicloEscolar->nombre }}
                            </td>

                            <td>
                                <span class="st Activo">
                                    Vigente
                                </span>
                            </td>

                            <td>
                                <a class="btn p"
                                   href="{{ route('constancias.show', $inscripcion) }}">
                                    Ver constancia
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                style="text-align:center; padding:30px;">

                                No se encontraron alumnos con
                                inscripción vigente.

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div style="margin-top:20px;">
            {{ $inscripciones->links() }}
        </div>

    </section>

@endsection