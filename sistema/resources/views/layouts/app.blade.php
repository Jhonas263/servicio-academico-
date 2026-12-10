<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#123b50">

    <title>@yield('title', 'Sistema de Gestión Escolar')</title>

    {{-- Estilos y JavaScript administrados por Vite --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body>

    {{-- Accesibilidad --}}
    <a class="skip" href="#contenido">
        Saltar al contenido
    </a>

    <div class="shell">

        {{-- Menú lateral --}}
        <x-sidebar />

        <div class="main">

            {{-- Barra superior --}}
            <header class="top">

                <div class="top-heading">
                    <strong>Servicio Académico</strong>
                    <small>Sistema de Gestión Escolar</small>
                </div>

                <div class="top-actions">

                    <span class="top-username">
                        {{ auth()->user()?->name ?? 'Invitado' }}
                    </span>

                    <span class="role-badge">
                        {{ ucfirst(auth()->user()?->rol ?? 'Sin rol') }}
                    </span>
                    <a href="{{ route('password.change') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                    Cambiar contraseña
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
                        @csrf
                        <button type="submit" class="logout-link" style="background:none; border:none; cursor:pointer; font:inherit;">
                            Salir
                        </button>
                    </form>

                </div>

            </header>

            {{-- Contenido de cada vista --}}
            <main id="contenido">

                @yield('content')

            </main>

        </div>

    </div>

    {{-- Scripts adicionales de cada vista --}}
    @stack('scripts')

</body>
</html>
