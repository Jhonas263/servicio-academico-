@extends('layouts.app')

@section('title', 'Registrar grupo escolar')

@section('content')

<section class="directory-page">

    <div class="head page-intro">

        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>

            <h1>Registrar grupo escolar</h1>

            <p class="sub">
                Crea un grupo dentro de un ciclo escolar.
            </p>
        </div>

        <a href="{{ route('grupos') }}" class="btn">
            Volver
        </a>

    </div>

    <div class="card directory-card"
         style="max-width:750px; padding:25px;">

        <h2>Información del grupo</h2>

        <p class="sub" style="margin-bottom:25px;">
            Configura el grado, grupo y capacidad de alumnos.
        </p>

        @if($ciclos->isEmpty())

            <p style="color:#b91c1c;">
                Debe existir al menos un ciclo escolar para registrar grupos.
            </p>

            <a href="{{ route('ciclos.index') }}" class="btn">
                Consultar ciclos escolares
            </a>

        @else

            <form method="POST"
                  action="{{ route('grupos.store') }}">

                @csrf

                @include('grupos.form', [
                    'textoBoton' => 'Registrar grupo'
                ])

            </form>

        @endif

    </div>

</section>

@endsection
