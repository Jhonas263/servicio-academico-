@extends('layouts.app')

@section('title', 'Ficha de Pago ' . $pago->folio)

@section('content')
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>

    <div class="head no-print">
        <div>
            <h1>Comprobante / Ficha de Pago</h1>
            <p class="sub">Folio oficial: {{ $pago->folio }}</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="window.print()" class="btn p">🖨️ Imprimir / Guardar PDF</button>
            <a href="{{ route('pagos') }}" class="btn">← Volver a Pagos</a>
        </div>
    </div>

    <section class="card" style="max-width: 720px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; border-bottom: 2px solid var(--line); padding-bottom: 15px; margin-bottom: 20px;">
            <div>
                <h2 style="margin: 0; color: var(--brand);">Sistema Académico Escolar</h2>
                <small style="color: var(--muted);">Departamento de Caja y Control Financiero</small>
            </div>
            <div style="text-align: right;">
                <strong>FOLIO: {{ $pago->folio }}</strong><br>
                <span class="st {{ $pago->estatus }}">{{ strtoupper($pago->estatus) }}</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <small style="color: var(--muted);">ALUMNO:</small><br>
                <strong>{{ $pago->inscripcion->alumno->nombres }} {{ $pago->inscripcion->alumno->apellido_paterno }} {{ $pago->inscripcion->alumno->apellido_materno }}</strong>
            </div>
            <div>
                <small style="color: var(--muted);">MATRÍCULA Y GRUPO:</small><br>
                <strong>{{ $pago->inscripcion->alumno->matricula }}</strong> ({{ $pago->inscripcion->grupo->grado ?? '' }}° {{ $pago->inscripcion->grupo->nombre_grupo ?? '' }})
            </div>
            <div>
                <small style="color: var(--muted);">FECHA DE EMISIÓN / VENCIMIENTO:</small><br>
                <strong>{{ $pago->fecha_vencimiento ?? now()->format('Y-m-d') }}</strong>
            </div>
            <div>
                <small style="color: var(--muted);">MÉTODO / FECHA DE PAGO:</small><br>

                             <strong>{{ $pago->estatus === 'Pagado' ? ($pago->metodo_pago . ' (' . $pago->fecha_pago . ')') : 'Pendiente de pago en ventanilla' }}</strong>
         </div>
     </div>

     <table style="margin-bottom: 20px;">
         <thead>
             <tr>
                 <th>Descripción del Concepto</th>
                 <th style="text-align: right;">Importe</th>
             </tr>
         </thead>
         <tbody>
             <tr>
                 <td>{{ $pago->concepto }}</td>
                 <td style="text-align: right;"><strong>${{ number_format($pago->importe, 2) }} MXN</strong></td>
             </tr>
         </tbody>
     </table>

     <p style="font-size: 12px; color: var(--muted); text-align: center; margin-top: 30px;">
         Documento generado electrónicamente por el Sistema Académico. Válido como ficha de referencia bancaria o comprobante de caja.
     </p>
 </section>
@endsection

