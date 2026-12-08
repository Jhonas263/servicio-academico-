@extends('layouts.app')

@section('title', 'Ciclos escolares | Servicio Académico')

@section('content')

<section class="directory-page">

    <div class="head page-intro">
        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>
            <h1>Ciclos escolares</h1>
            <p class="sub">
                Consulta y administra los periodos escolares.
            </p>
        </div>

        @if(auth()->user()->rol === 'administrador')
            <a href="{{ route('ciclos.create') }}" class="btn p">
                + Nuevo ciclo escolar
            </a>
        @endif
    </div>

    @if(session('exito'))
        <div class="card" style="padding:15px; color:#166534; margin-bottom:15px;">
            {{ session('exito') }}
        </div>
    @endif

    @if($errors->any())
        <div class="card" style="padding:15px; color:#b91c1c; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="directory-summary">

        <div class="summary-tile">
            <span>Ciclos registrados</span>
            <strong>{{ $totalCiclos }}</strong>
        </div>

        <div class="summary-tile">
            <span>Ciclos activos</span>
            <strong>{{ $ciclosActivos }}</strong>
        </div>

        <div class="summary-tile">
            <span>Ciclos vigentes</span>
            <strong>{{ $ciclosVigentes }}</strong>
        </div>

    </div>

    <div class="card directory-card">

        <div class="directory-heading">
            <h2>Periodos escolares registrados</h2>
            <p class="sub">
                Historial de ciclos escolares de la institución.
            </p>
        </div>

        <div style="overflow-x:auto;">

            <table class="tabla-ciclos">
                <thead>
                    <tr>
                        <th>Ciclo escolar</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de finalización</th>
                        <th>Grupos</th>
                        <th>Estado</th>

                        @if(auth()->user()->rol === 'administrador')
                            <th>Acciones</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($ciclos as $ciclo)

                        <tr>
                            <td>
                                <strong>{{ $ciclo->nombre }}</strong>
                            </td>

                            <td>
                                {{ $ciclo->fecha_inicio->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $ciclo->fecha_fin->format('d/m/Y') }}
                            </td>

                            <td>{{ $ciclo->grupos_count }}</td>

                            <td>
                                @if($ciclo->estaVigente())
                                    <span class="ciclo-estado vigente">
                                        Vigente
                                    </span>
                                @elseif(!$ciclo->activo)
                                    <span class="ciclo-estado inactivo">
                                        Inactivo
                                    </span>
                                @elseif($ciclo->fecha_inicio->gt(today()))
                                    <span class="ciclo-estado programado">
                                        Programado
                                    </span>
                                @else
                                    <span class="ciclo-estado vencido">
                                        Vencido
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->rol === 'administrador')

                                <td>
                                    <div class="acciones-ciclo">

                                        <a href="{{ route('ciclos.edit', $ciclo) }}"
                                           class="btn">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('ciclos.estado', $ciclo) }}"
                                              onsubmit="return confirm('¿Deseas cambiar el estado de este ciclo escolar?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn"
                                                    @disabled(!$ciclo->activo && $ciclo->fecha_fin->lt(today()))>

                                                {{ $ciclo->activo ? 'Desactivar' : 'Activar' }}

                                            </button>

                                        </form>

                                    </div>
                                </td>

                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->rol === 'administrador' ? 6 : 5 }}"
                                style="text-align:center; padding:30px;">

                                No hay ciclos escolares registrados.

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div style="margin-top:20px;">
            {{ $ciclos->links() }}
        </div>

    </div>

</section>

<style>
    .tabla-ciclos {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .tabla-ciclos th,
    .tabla-ciclos td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabla-ciclos th {
        background: #f1f5f9;
        color: #334155;
        white-space: nowrap;
    }

    .ciclo-estado {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .vigente {
        background: #dcfce7;
        color: #166534;
    }

    .inactivo {
        background: #e2e8f0;
        color: #475569;
    }

    .programado {
        background: #dbeafe;
        color: #1e40af;
    }

    .vencido {
        background: #fee2e2;
        color: #991b1b;
    }

    .acciones-ciclo {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
</style>

@endsection
