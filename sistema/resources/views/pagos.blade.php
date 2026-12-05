@extends('layouts.app')

@section('title', 'Control de Pagos | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Control de Pagos Escolares</h1>
            <p class="sub">Registro de colegiaturas, estado de cuenta y emisión de fichas de pago.</p>
        </div>
    </div>

    @if (session('exito'))
        <div class="card" style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('exito') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card" style="border-left: 4px solid var(--bad); color: var(--bad);">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KPIs Financieros Reales --}}
    <section class="kpis">
        <div class="card kpi">
            <b>${{ number_format($totalRecaudado, 2) }}</b>
            <span>Total Recaudado (Pagado)</span>
        </div>
        <div class="card kpi">
            <b style="color: var(--warn);">${{ number_format($totalPendiente, 2) }}</b>
            <span>Saldo por Cobrar (Pendiente/Vencido)</span>
        </div>
        <div class="card kpi">
            <b style="color: var(--ok);">{{ $conteoPagados }}</b>
            <span>Recibos Liquidados</span>
        </div>
    </section>

    {{-- Formulario de Registro de Pago / Cargo --}}
    <section class="card">
        <h2>Registrar Movimiento de Pago</h2>
        <form action="{{ route('pagos.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 15px;">
                <label>Alumno Inscrito *
                    <select name="inscripcion_id" required style="width:100%;">
                        <option value="">-- Seleccionar alumno --</option>
                        @foreach ($inscripciones as $insc)
                            <option value="{{ $insc->id }}">
                                {{ $insc->alumno->matricula }} — {{ $insc->alumno->nombres }} {{ $insc->alumno->apellido_paterno }} ({{ $insc->grupo->grado }}° {{ $insc->grupo->nombre_grupo }})
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>Concepto *
                    <input type="text" name="concepto" placeholder="Ej. Colegiatura Diciembre 2026" required style="width:100%;">
                </label>
                <label>Monto ($ MXN) *
                    <input type="number" step="0.01" min="1" name="monto" placeholder="1500.00" required style="width:100%;">
                </label>
                <label>Estado del Pago *
                    <select name="estatus" style="width:100%;">
                        <option value="Pagado">Pagado (Liquidado ahora)</option>
                        <option value="Pendiente">Pendiente (Generar ficha)</option>
                        <option value="Vencido">Vencido</option>
                    </select>
                </label>
                <label>Método de Pago
                    <select name="metodo_pago" style="width:100%;">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia Bancaria</option>
                        <option value="Tarjeta">Tarjeta Débito/Crédito</option>
                    </select>
                </label>
            </div>
            <br>
            <button type="submit" class="btn p">Registrar Movimiento</button>
        </form>
    </section>

    {{-- Filtros --}}
    <section class="card">
        <form action="{{ route('pagos') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="buscar" placeholder="Buscar por folio, matrícula, alumno o concepto..." value="{{ request('buscar') }}" style="flex: 1; min-width: 240px;">
            <select name="estatus">
                <option value="">Todos los estados</option>
                <option value="Pagado" {{ request('estatus') == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                <option value="Pendiente" {{ request('estatus') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="Vencido" {{ request('estatus') == 'Vencido' ? 'selected' : '' }}>Vencido</option>
            </select>
            <button type="submit" class="btn">Filtrar</button>
            <a href="{{ route('pagos') }}" class="btn s" style="display:inline-flex; align-items:center;">Limpiar</a>
        </form>
    </section>

    {{-- Tabla de Estado de Cuenta --}}
    <section class="card tw">
        <table>
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Matrícula</th>
                    <th>Alumno</th>
                    <th>Concepto</th>
                    <th>Monto</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pagos as $pago)
                    <tr>
                        <td><strong>{{ $pago->folio }}</strong></td>
                        <td>{{ $pago->inscripcion->alumno->matricula ?? '—' }}</td>
                        <td>{{ $pago->inscripcion->alumno->nombres ?? '' }} {{ $pago->inscripcion->alumno->apellido_paterno ?? '' }}</td>
                        <td>{{ $pago->concepto }}</td>
                        <td><strong>${{ number_format($pago->importe, 2) }}</strong></td>
                        <td><span class="st {{ $pago->estatus }}">{{ $pago->estatus }}</span></td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('pagos.ficha', $pago) }}" class="btn s">Ver Ficha / PDF</a>
                            @if ($pago->estatus !== 'Pagado')
                                <form action="{{ route('pagos.liquidar', $pago) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn s" style="color: var(--ok); border-color: var(--ok);">Cobrar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--muted);">No hay movimientos financieros registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
