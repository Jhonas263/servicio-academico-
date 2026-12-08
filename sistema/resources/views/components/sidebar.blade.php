<aside class="side">

    <div class="side-brand">
        <div class="brand-symbol">SA</div>

        <div class="brand-details">
            <strong>Servicio Académico</strong>
            <small>Gestión Escolar</small>
        </div>
    </div>

    @php
        $usuario = auth()->user();
        $rol = $usuario?->rol ?? '';
    @endphp

    <div class="side-menu">
        <p class="menu-heading">MENÚ PRINCIPAL</p>

        <a href="{{ route('home') }}"
           class="side-link {{ request()->routeIs('home') ? 'active' : '' }}"
           @if(request()->routeIs('home')) aria-current="page" @endif>
            <span class="side-icon">⌂</span>
            <span>Inicio</span>
        </a>

        @if(in_array($rol, ['administrador', 'secretaria']))
            <a href="{{ route('alumnos') }}"
               class="side-link {{ request()->routeIs('alumnos*') ? 'active' : '' }}"
               @if(request()->routeIs('alumnos*')) aria-current="page" @endif>
                <span class="side-icon">♙</span>
                <span>Alumnos</span>
            </a>

        @endif

@if(in_array($rol, ['administrador', 'secretaria', 'direccion'], true))

    <a href="{{ route('constancias.index') }}"
       class="side-link {{ request()->routeIs('constancias.*') ? 'active' : '' }}"
       @if(request()->routeIs('constancias.*'))
           aria-current="page"
       @endif>

        <span class="side-icon">▤</span>
        <span>Constancias</span>

    </a>

@endif

        @if(in_array($rol, ['administrador', 'docente']))
            <a href="{{ route('calificaciones') }}"
               class="side-link {{ request()->routeIs('calificaciones*') ? 'active' : '' }}"
               @if(request()->routeIs('calificaciones*')) aria-current="page" @endif>
                <span class="side-icon">✎</span>
                <span>Calificaciones</span>
            </a>
        @endif

        @if($rol === 'administrador')
            <a href="{{ route('docentes') }}"
               class="side-link {{ request()->routeIs('docentes*') ? 'active' : '' }}"
               @if(request()->routeIs('docentes*')) aria-current="page" @endif>
                <span class="side-icon">♧</span>
                <span>Docentes</span>
            </a>

            <a href="{{ route('grupos') }}"
               class="side-link {{ request()->routeIs('grupos*') ? 'active' : '' }}"
               @if(request()->routeIs('grupos*')) aria-current="page" @endif>
                <span class="side-icon">▦</span>
                <span>Grupos</span>
            </a>

            <a href="{{ route('materias') }}"
               class="side-link {{ request()->routeIs('materias*') ? 'active' : '' }}"
               @if(request()->routeIs('materias*')) aria-current="page" @endif>
                <span class="side-icon">▤</span>
                <span>Materias</span>
            </a>
        @endif

        @if(in_array($rol, ['administrador', 'cajero']))
            <p class="menu-heading menu-heading-space">
                ADMINISTRACIÓN
            </p>

            <a href="{{ route('pagos') }}"
               class="side-link {{ request()->routeIs('pagos*') ? 'active' : '' }}"
               @if(request()->routeIs('pagos*')) aria-current="page" @endif>
                <span class="side-icon">$</span>
                <span>Pagos</span>
            </a>
        @endif

    </div>

    <div class="side-footer">
        <div class="user-avatar">
            {{ mb_strtoupper(mb_substr($usuario?->name ?? 'U', 0, 1)) }}
        </div>

        <div class="side-user">
            <strong>{{ $usuario?->name ?? 'Invitado' }}</strong>
            <small style="text-transform: capitalize;">{{ $rol ?: 'Sin rol' }}</small>
        </div>
    </div>

</aside>
