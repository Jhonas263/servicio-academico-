@extends('layouts.app')

@section('title', 'Editar grupo escolar')

@section('content')

<section class="directory-page">

    <div class="head page-intro">

        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>

            <h1>Editar grupo escolar</h1>

            <p class="sub">
                Actualiza la información del grupo seleccionado.
            </p>
        </div>

        <a href="{{ route('grupos') }}" class="btn">
            Volver
        </a>

    </div>

    <div class="card directory-card"
         style="max-width:750px; padding:25px;">

        <h2>Grupo {{ $grupo->nombre_completo }}</h2>

        <p class="sub" style="margin-bottom:25px;">
            Ciclo escolar {{ $grupo->cicloEscolar->nombre }}
        </p>

        <div style="background:#eff6ff; color:#1e40af; padding:15px; border-radius:8px; margin-bottom:20px;">

            Los grupos con inscripciones, docentes o materias
            asociados no pueden cambiar de grado, nombre o ciclo escolar.

            La capacidad tampoco puede ser inferior al número
            de inscripciones activas.

        </div>

        <form method="POST"
              action="{{ route('grupos.update', $grupo) }}">

            @csrf
            @method('PUT')

            @include('grupos.form', [
                'textoBoton' => 'Guardar cambios'
            ])

        </form>

    </div>

</section>

@endsection
