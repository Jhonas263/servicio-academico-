
@extends('layouts.app')

@section('title', 'Registrar ciclo escolar')

@section('content')

<section class="directory-page">

    <div class="head page-intro">
        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>
            <h1>Registrar ciclo escolar</h1>

            <p class="sub">
                Configura un nuevo periodo académico.
            </p>
        </div>

        <a href="{{ route('ciclos.index') }}" class="btn">
            Volver
        </a>
    </div>

    <div class="card directory-card"
         style="max-width:750px; padding:25px;">

        <h2>Información del ciclo escolar</h2>

        <p class="sub" style="margin-bottom:25px;">
            Los nuevos ciclos se registran como inactivos.
            Podrás activarlos posteriormente.
        </p>

        <form method="POST" action="{{ route('ciclos.store') }}">

            @csrf

            @include('ciclos.form', [
                'textoBoton' => 'Registrar ciclo escolar'
            ])

        </form>

    </div>

</section>

@endsection
