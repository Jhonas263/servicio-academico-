
@extends('layouts.app')

@section('title', 'Grupos | Servicio Académico')

@section('content')

<section class="directory-page">

    <div class="head page-intro">
        <div>
            <span class="eyebrow">ORGANIZACIÓN ACADÉMICA</span>
            <h1>Grupos escolares</h1>
            <p class="sub">
                Consulta y administra los grupos de la institución.
            </p>
        </div>

        <a href="{{ route('grupos.create') }}" class="btn p">
            + Nuevo grupo
        </a>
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
            <span>Grupos registrados</span>
            <strong>{{ $totalGrupos }}</strong>
        </div>

        <div class="summary-tile">
            <span>Grupos en ciclos vigentes</span>
            <strong>{{ $gruposVigentes }}</strong>
        </div>

        <div class="summary-tile">
            <span>Inscripciones activas</span>
            <strong>{{ $totalInscripciones }}</strong>
        </div>

    </div>

    <div class="card directory-card">

        <div class="directory-heading">
            <h2>Consultar grupos</h2>
            <p class="sub">
                Filtra los grupos por ciclo escolar, grado o nombre.
            </p>
        </div>

        <form method="GET"
              action="{{ route('grupos') }}"
              class="directory-filters">

            <div class="form-field">
                <label for="buscar">Buscar grupo</label>

                <input type="search"
                       id="buscar"
                       name="buscar"
                       maxlength="100"
                       placeholder="Ej. A o 2026-2027"
                       value="{{ request('buscar') }}">
            </div>

            <div class="form-field">
                <label for="ciclo_escolar_id">Ciclo escolar</label>

                <select name="ciclo_escolar_id"
                        id="ciclo_escolar_id">

                    <option value="">Todos los ciclos</option>

                    @foreach($ciclos as $ciclo)
                        <option value="{{ $ciclo->id }}"
                            @selected(request('ciclo_escolar_id') == $ciclo->id)>

                            {{ $ciclo->nombre }}

                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-field">
                <label for="grado">Grado</label>

                <select name="grado" id="grado">

                    <option value="">Todos los grados</option>

                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}"
                            @selected(request('grado') == $i)>

                            {{ $i }}° grado

                        </option>
                    @endfor

                </select>
            </div>

            <button type="submit" class="btn p">
                Buscar
            </button>

            <a href="{{ route('grupos') }}" class="btn">
                Limpiar filtros
            </a>

        </form>

        <div class="grupos-grid">

            @forelse($grupos as $grupo)

                @php
                    $ocupados = $grupo->inscripciones_activas_count;

                    $disponibles = $grupo->capacidad === null
                        ? null
                        : max(0, $grupo->capacidad - $ocupados);

                    $porcentaje = $grupo->capacidad > 0
                        ? min(100, round(($ocupados / $grupo->capacidad) * 100))
                        : 0;
                @endphp

                <article class="grupo-card">

                    <div class="grupo-card-top">

                        <span class="grupo-avatar">
                            {{ $grupo->grado }}{{ $grupo->nombre_grupo }}
                        </span>

                        @if($grupo->cicloEscolar->estaVigente())
                            <span class="grupo-estado vigente">
                                Vigente
                            </span>
                        @else
                            <span class="grupo-estado no-vigente">
                                No vigente
                            </span>
                        @endif

                    </div>

                    <h3>{{ $grupo->nombre_completo }}</h3>

                    <p>
                        Ciclo escolar {{ $grupo->cicloEscolar->nombre }}
                    </p>

                    <div class="grupo-info">
                        <span>Alumnos inscritos</span>
                        <strong>{{ $ocupados }}</strong>
                    </div>

                    <div class="grupo-info">
                        <span>Capacidad máxima</span>
                        <strong>{{ $grupo->capacidad ?? 'Sin límite' }}</strong>
                    </div>

                    <div class="grupo-info">
                        <span>Lugares disponibles</span>
                        <strong>{{ $disponibles ?? 'Sin límite' }}</strong>
                    </div>

                    @if($grupo->capacidad !== null)

                        <div style="margin-top:15px;">

                            <small>
                                Ocupación: {{ $porcentaje }}%
                            </small>

                            <div class="ocupacion-barra">

                                <div class="ocupacion-progreso"
                                     style="width:{{ $porcentaje }}%; background:{{ $porcentaje >= 100 ? '#dc2626' : '#0e7490' }};">
                                </div>

                            </div>

                        </div>

                    @endif

                    <div class="grupo-acciones">

                        <a href="{{ route('grupos.show', $grupo) }}"
                           class="btn p">
                            Ver detalles
                        </a>

                        <a href="{{ route('grupos.edit', $grupo) }}"
                           class="btn">
                            Editar
                        </a>

                    </div>

                </article>

            @empty

                <p style="padding:25px;">
                    No se encontraron grupos registrados.
                </p>

            @endforelse

        </div>

        <div style="margin-top:25px;">
            {{ $grupos->links() }}
        </div>

    </div>

</section>

<style>
    .grupos-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-top: 20px;
    }

    .grupo-card {
        background: #ffffff;
        border: 1px solid #dce5ec;
        border-radius: 15px;
        padding: 22px;
        transition: box-shadow .2s, transform .2s;
    }

    .grupo-card:hover {
        box-shadow: 0 8px 24px rgba(15, 50, 70, .08);
        transform: translateY(-2px);
    }

    .grupo-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .grupo-avatar {
        display: grid;
        place-items: center;
        background: #e0f2fe;
        color: #075985;
        min-width: 51px;
        min-height: 51px;
        padding: 8px;
        border-radius: 13px;
        font-weight: 800;
        font-size: 18px;
        overflow-wrap: anywhere;
    }

    .grupo-card h3 {
        font-size: 22px;
        margin: 18px 0 5px;
    }

    .grupo-card p {
        color: #718096;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .grupo-info {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #edf2f7;
        padding: 11px 0;
        gap: 12px;
    }

    .grupo-info span {
        color: #718096;
    }

    .grupo-info strong {
        color: #203447;
    }

    .grupo-estado {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .vigente {
        background: #dcfce7;
        color: #166534;
    }

    .no-vigente {
        background: #e2e8f0;
        color: #475569;
    }

    .grupo-acciones {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .ocupacion-barra {
        background: #e2e8f0;
        height: 8px;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 8px;
    }

    .ocupacion-progreso {
        height: 100%;
        border-radius: 10px;
    }

    @media(max-width:1050px) {
        .grupos-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:650px) {
        .grupos-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection
