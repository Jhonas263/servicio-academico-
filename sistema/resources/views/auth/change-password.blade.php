@extends('auth.layout')

@section('title', 'Cambiar contraseña')

@section('content')

    <h1>Cambiar contraseña</h1>

    <p>Actualiza la contraseña de tu cuenta.</p>

    @if (session('status'))
        <p role="status">
            Tu contraseña se ha actualizado correctamente.
        </p>
    @endif

    @if ($errors->updatePassword->any())
        <div role="alert">
            <ul>
                @foreach ($errors->updatePassword->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('user-password.update') }}">

        @csrf
        @method('PUT')

        <label>
            Contraseña actual

            <input
                type="password"
                name="current_password"
                autocomplete="current-password"
                required
            >
        </label>

        <label>
            Nueva contraseña

            <input
                type="password"
                name="password"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </label>

        <div>
            <strong>Requisitos de contraseña:</strong>

            <ul>
                <li>Mínimo 8 caracteres.</li>
                <li>Una letra mayúscula.</li>
                <li>Una letra minúscula.</li>
                <li>Un número.</li>
                <li>Un símbolo especial.</li>
            </ul>
        </div>

        <label>
            Confirmar nueva contraseña

            <input
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </label>

        <button type="submit" class="btn">
            Cambiar contraseña
        </button>

    </form>

    <a href="{{ route('home') }}" class="btn secondary">
        Volver al inicio
    </a>

@endsection
