
@extends('layouts.app')

@section('title', 'Editar ciclo escolar')

@section('content')

<section class="directory-page">

    <div class="head page-intro">

        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>

            <h1>Editar ciclo escolar</h1>

            <p class="sub">
                Actualiza la información del periodo académico.
            </p>
        </div>

        <a href="{{ route('ciclos.index') }}" class="btn">
            Volver
        </a>

    </div>

    <div class="card directory-card"
         style="max-width:750px; padding:25px;">

        <h2>Ciclo {{ $ciclo->nombre }}</h2>

        <p class="sub" style="margin-bottom:25px;">
            Modifica los datos correspondientes al ciclo escolar.
        </p>

        <form method="POST"
              action="{{ route('ciclos.update', $ciclo) }}">

            @csrf
            @method('PUT')

            @include('ciclos.form', [
                'textoBoton' => 'Guardar cambios'
            ])

        </form>

    </div>

</section>

@endsection
