@extends('auth.layout')

@section('title', 'Recuperar contraseña')

@section('content')

    <h1>Recuperar contraseña</h1>

    <p>
        Ingresa el correo electrónico asociado a tu cuenta
        para solicitar un enlace de recuperación.
    </p>

    @if (session('status'))
        <div role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">

        @csrf

        <label>
            Correo electrónico

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus
            >
        </label>

        <button type="submit" class="btn">
            Enviar enlace de recuperación
        </button>

    </form>

    <a href="{{ route('login') }}" class="btn secondary">
        Volver al inicio de sesión
    </a>

@endsection
