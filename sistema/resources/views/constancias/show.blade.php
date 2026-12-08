
@extends('layouts.app')

@section('title', 'Vista previa de constancia')

@section('content')

    @php
        $alumno = $inscripcion->alumno;
        $grupo = $inscripcion->grupo;
        $ciclo = $grupo->cicloEscolar;
    @endphp

    <div class="head">
        <div>
            <h1>Constancia de estudios</h1>
            <p class="sub">
                Verifica la información antes de generar el documento.
            </p>
        </div>

        <a href="{{ route('constancias.index') }}" class="btn">
            Volver a constancias
        </a>
    </div>

    <section class="card" style="max-width:850px; margin:0 auto;">

        <h2>Información académica</h2>

        <table>
            <tbody>
                <tr>
                    <th>Nombre del alumno</th>
                    <td>
                        {{ $alumno->nombres }}
                        {{ $alumno->apellido_paterno }}
                        {{ $alumno->apellido_materno }}
                    </td>
                </tr>

                <tr>
                    <th>Matrícula</th>
                    <td>{{ $alumno->matricula }}</td>
                </tr>

                <tr>
                    <th>Grado y grupo</th>
                    <td>
                        {{ $grupo->grado }}°
                        {{ $grupo->nombre_grupo }}
                    </td>
                </tr>

                <tr>
                    <th>Ciclo escolar</th>
                    <td>{{ $ciclo->nombre }}</td>
                </tr>

                <tr>
                    <th>Fecha de inscripción</th>
                    <td>
                        {{ \Illuminate\Support\Carbon::parse(
                            $inscripcion->fecha_inscripcion
                        )->format('d/m/Y') }}
                    </td>
                </tr>

                <tr>
                    <th>Estado de inscripción</th>
                    <td>{{ $inscripcion->estatus }}</td>
                </tr>

                <tr>
                    <th>Fecha de expedición</th>
                    <td>{{ now()->format('d/m/Y') }}</td>
                </tr>
            </tbody>
        </table>

        <div style="display:flex; gap:10px; flex-wrap:wrap;
                    margin-top:25px;">

            <a href="{{ route('constancias.pdf', $inscripcion) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn p">
                Visualizar PDF / Imprimir
            </a>

            <a href="{{ route('constancias.pdf', [
                    'inscripcion' => $inscripcion->id,
                    'descargar' => 1
                ]) }}"
               class="btn">
                Descargar PDF
            </a>

        </div>

    </section>

@endsection
