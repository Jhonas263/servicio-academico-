
@extends('layouts.app')

@section('title', 'Inscribir alumno')

@section('content')

<section class="directory-page">

    <div class="head page-intro">

        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>

            <h1>Inscribir alumno</h1>

            <p class="sub">
                Registra un alumno en el grupo
                {{ $grupo->nombre_completo }}.
            </p>
        </div>

        <a href="{{ route('grupos.show', $grupo) }}" class="btn">
            Volver
        </a>

    </div>

    <div class="directory-summary">

        <div class="summary-tile">
            <span>Grupo</span>
            <strong>{{ $grupo->nombre_completo }}</strong>
        </div>

        <div class="summary-tile">
            <span>Ciclo escolar</span>
            <strong>{{ $grupo->cicloEscolar->nombre }}</strong>
        </div>

        <div class="summary-tile">
            <span>Lugares disponibles</span>

            <strong>
                {{ $grupo->capacidad === null
                    ? 'Sin límite'
                    : max(0, $grupo->capacidad - $grupo->inscripcionesActivas()->count()) }}
            </strong>
        </div>

    </div>

    <div class="card directory-card"
         style="max-width:800px; padding:25px;">

        <h2>Información de la inscripción</h2>

        <p class="sub" style="margin-bottom:25px;">
            Selecciona un alumno disponible para este ciclo escolar.
        </p>

        @if($errors->any())

            <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">

                <strong>Revisa los siguientes datos:</strong>

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        @if($alumnos->isEmpty())

            <p style="color:#64748b;">
                No hay alumnos disponibles para inscribir en este grupo.
            </p>

            <a href="{{ route('alumnos') }}"
               class="btn"
               style="margin-top:15px;">
                Consultar alumnos
            </a>

        @else

            <form method="POST"
                  action="{{ route('inscripciones.store', $grupo) }}">

                @csrf

                <div class="form-field" style="margin-bottom:20px;">

                    <label for="alumno_id">Alumno</label>

                    <select name="alumno_id"
                            id="alumno_id"
                            required>

                        <option value="">Selecciona un alumno</option>

                        @foreach($alumnos as $alumno)

                            <option value="{{ $alumno->id }}"
                                @selected(old('alumno_id') == $alumno->id)>

                                {{ $alumno->matricula }} -
                                {{ $alumno->nombres }}
                                {{ $alumno->apellido_paterno }}
                                {{ $alumno->apellido_materno }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-field" style="margin-bottom:20px;">

                    <label>Fecha de inscripción</label>

                    <input type="text"
                           value="{{ today()->format('d/m/Y') }}"
                           readonly>

                </div>

                <div style="display:flex; gap:12px; flex-wrap:wrap;">

                    <button type="submit" class="btn p">
                        Confirmar inscripción
                    </button>

                    <a href="{{ route('grupos.show', $grupo) }}"
                       class="btn">
                        Cancelar
                    </a>

                </div>

            </form>

        @endif

    </div>

</section>

@endsection
