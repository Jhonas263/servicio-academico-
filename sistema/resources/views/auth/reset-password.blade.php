@extends('auth.layout')

@section('title', 'Restablecer contraseña')

@section('content')

    <h1>Restablecer contraseña</h1>

    <p>
        Ingresa una nueva contraseña para recuperar
        el acceso a tu cuenta.
    </p>

    <form method="POST" action="{{ route('password.update') }}">

        @csrf

        <input
            type="hidden"
            name="token"
            value="{{ $request->route('token') }}"
        >

        <label>
            Correo electrónico

            <input
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                autocomplete="email"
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
                autofocus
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
            Restablecer contraseña
        </button>

    </form>

    <a href="{{ route('login') }}" class="btn secondary">
        Volver al inicio de sesión
    </a>

@endsection
