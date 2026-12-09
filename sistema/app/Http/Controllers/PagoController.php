<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pago::with('inscripcion.alumno');

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('folio', 'like', "%{$termino}%")
                  ->orWhere('concepto', 'like', "%{$termino}%")
                  ->orWhereHas('inscripcion.alumno', function ($qa) use ($termino) {
                      $qa->where('matricula', 'like', "%{$termino}%")
                         ->orWhere('nombres', 'like', "%{$termino}%")
                         ->orWhere('apellido_paterno', 'like', "%{$termino}%");
                  });
            });
        }

        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        }

        $pagos = $query->orderBy('id', 'desc')->get();

        $totalRecaudado = Pago::where('estatus', 'Pagado')->sum('importe');
        $totalPendiente = Pago::whereIn('estatus', ['Pendiente', 'Vencido'])->sum('importe');
        $conteoPagados = Pago::where('estatus', 'Pagado')->count();

        $grupoDefault = \App\Models\Grupo::first();
        if ($grupoDefault) {
            foreach (\App\Models\Alumno::where("estatus", "Activo")->doesntHave("inscripciones")->get() as $al) {
                Inscripcion::create([
                    "alumno_id" => $al->id,
                    "grupo_id" => $grupoDefault->id,
                    "fecha_inscripcion" => now()->toDateString(),
                    "estatus" => "Activa",
                ]);
            }
        }
        $inscripciones = Inscripcion::with(['alumno', 'grupo'])
            ->where('estatus', 'Activa')
            ->get();

        return view('pagos', compact(
            'pagos',
            'totalRecaudado',
            'totalPendiente',
            'conteoPagados',
            'inscripciones'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'inscripcion_id' => 'required|exists:inscripciones,id',
            'concepto' => 'required|string|max:120',
            'monto' => 'required|numeric|min:1|max:99999',
            'estatus' => 'required|in:Pagado,Pendiente,Vencido',
            'metodo_pago' => 'nullable|string|max:50',
        ]);

        $folio = 'PAG-' . date('Y') . '-' . str_pad(Pago::count() + 1, 4, '0', STR_PAD_LEFT);

        Pago::create([
            'inscripcion_id' => $request->inscripcion_id,
            'folio' => $folio,
            'concepto' => $request->concepto,
            'periodo' => now()->format('Y-m'),
            'importe' => $request->monto,
            'fecha_pago' => now()->toDateString(),
            'metodo_pago' => $request->estatus === 'Pagado' ? ($request->metodo_pago ?? 'Efectivo') : 'Pendiente en caja',
            'estatus' => $request->estatus,
            'registrado_por' => $request->user()?->id,
        ]);

        return redirect()->route('pagos')->with('exito', "Movimiento registrado con folio {$folio}.");
    }

    public function liquidar(Pago $pago)
    {
        $pago->update([
            'estatus' => 'Pagado',
            'fecha_pago' => now()->toDateString(),
            'metodo_pago' => 'Efectivo',
        ]);

        return redirect()->route('pagos')->with('exito', "Folio {$pago->folio} marcado como Pagado.");
    }

    public function ficha(Pago $pago)
    {
        $pago->load('inscripcion.alumno', 'inscripcion.grupo');
        return view('ficha', compact('pago'));
    }
}
