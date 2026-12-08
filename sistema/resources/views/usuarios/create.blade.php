@extends('layouts.app')

@section('title', 'Nuevo usuario | Servicio Académico')

@section('content')

<div class="head">

    <div>
        <h1>Registrar usuario</h1>
        <p class="sub">
            Crear una cuenta y asignar sus permisos.
        </p>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn">
        Volver
    </a>

</div>

<section class="card">

    <form method="POST" action="{{ route('usuarios.store') }}">

        @csrf

        @include('usuarios.form')

    </form>

</section>

@endsection
