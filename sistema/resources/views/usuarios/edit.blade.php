@extends('layouts.app')

@section('title', 'Editar usuario | Servicio Académico')

@section('content')

<div class="head">

    <div>
        <h1>Editar usuario</h1>
        <p class="sub">
            Actualizar información y permisos de la cuenta.
        </p>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn">
        Volver
    </a>

</div>

<section class="card">

    <p>
        <strong>Estado:</strong>
        {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
    </p>

    <p>
        <strong>Autenticación de dos factores:</strong>
        {{ $usuario->tiene2FAConfirmado() ? 'Configurada' : 'Pendiente' }}
    </p>

    <form method="POST"
          action="{{ route('usuarios.update', $usuario) }}">

        @csrf
        @method('PUT')

        @include('usuarios.form')

    </form>

</section>

@endsection
