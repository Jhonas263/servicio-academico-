@extends('layouts.app')

@section('title', 'Usuarios y roles | Servicio Académico')

@section('content')

<div class="head">
    <div>
        <h1>Usuarios y roles</h1>
        <p class="sub">
            Administración de cuentas y permisos del sistema.
        </p>
    </div>

    <a href="{{ route('usuarios.create') }}" class="btn">
        + Nuevo usuario
    </a>
</div>

@if (session('status'))
    <div class="card" role="status"
         style="border-left: 4px solid #16a34a;">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="card" role="alert"
         style="border-left: 4px solid #dc2626;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<section class="kpis">

    <div class="card kpi">
        <b>{{ $stats['total'] }}</b>
        <span>Usuarios registrados</span>
    </div>

    <div class="card kpi">
        <b>{{ $stats['activos'] }}</b>
        <span>Usuarios activos</span>
    </div>

    <div class="card kpi">
        <b>{{ $stats['inactivos'] }}</b>
        <span>Usuarios inactivos</span>
    </div>

    <div class="card kpi">
        <b>{{ $stats['roles'] }}</b>
        <span>Roles disponibles</span>
    </div>

</section>

<section class="card">

    <form method="GET"
          action="{{ route('usuarios.index') }}"
          style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

        <input type="search"
               name="buscar"
               value="{{ $busqueda }}"
               aria-label="Buscar usuario"
               placeholder="Buscar por nombre o correo"
               style="flex:1; min-width:200px; padding:10px;">

        <button type="submit" class="btn">
            Buscar
        </button>

        <a href="{{ route('usuarios.index') }}" class="btn">
            Limpiar
        </a>

    </form>

    <div style="overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo electrónico</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>2FA</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($usuarios as $usuario)

                    <tr>

                        <td>{{ $usuario->id }}</td>

                        <td>{{ $usuario->name }}</td>

                        <td>{{ $usuario->email }}</td>

                        <td>{{ $usuario->nombre_rol }}</td>

                        <td>
                            @if ($usuario->activo)
                                <span style="color:#15803d;">
                                    Activo
                                </span>
                            @else
                                <span style="color:#dc2626;">
                                    Inactivo
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($usuario->tiene2FAConfirmado())
                                <span style="color:#15803d;">
                                    Configurado
                                </span>
                            @else
                                <span style="color:#b45309;">
                                    Pendiente
                                </span>
                            @endif
                        </td>
                        <td>
                            @if(auth()->user()->puedeGestionarUsuario($usuario))

                            <div style="display:flex; gap:8px; flex-wrap:wrap;">

                           <a href="{{ route('usuarios.edit', $usuario) }}"
                           class="btn">
                            Editar
                           </a>

                           @if(auth()->id() !== $usuario->id)

                           <form method="POST"
                            action="{{ route('usuarios.estado', $usuario) }}"
                           onsubmit="return confirm('¿Deseas cambiar el estado de esta cuenta?');">

                           @csrf
                           @method('PATCH')

                           <button type="submit" class="btn">
                            {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                           </button>

                           </form>

                           @else
                           <small>Tu cuenta</small>
                           @endif

                            </div>

                           @else

                           <span style="color:#64748b;">
                               Cuenta protegida
                           </span>

                           @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px;">
                            No se encontraron usuarios.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($usuarios->hasPages())
        <div style="display:flex; gap:12px; align-items:center; margin-top:20px;">

            @if (!$usuarios->onFirstPage())
                <a class="btn" href="{{ $usuarios->previousPageUrl() }}">
                    Anterior
                </a>
            @endif

            <span>
                Página {{ $usuarios->currentPage() }}
                de {{ $usuarios->lastPage() }}
            </span>

            @if ($usuarios->hasMorePages())
                <a class="btn" href="{{ $usuarios->nextPageUrl() }}">
                    Siguiente
                </a>
            @endif

        </div>
    @endif

</section>

@endsection
