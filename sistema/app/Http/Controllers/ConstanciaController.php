<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ConstanciaController extends Controller
{
    private function inscripcionesVigentes()
    {
        return Inscripcion::query()
            ->with(['alumno', 'grupo.cicloEscolar'])
            ->where('estatus', 'Activa')
            ->whereHas('alumno', function ($query) {
                $query->where('estatus', 'Activo');
            })
            ->whereHas('grupo.cicloEscolar', function ($query) {
                $query->where('activo', true)
                    ->whereDate('fecha_inicio', '<=', today())
                    ->whereDate('fecha_fin', '>=', today());
            })
            ->whereDate('fecha_inscripcion', '<=', today());
    }

    public function index(Request $request)
    {
        $request->validate([
            'buscar' => 'nullable|string|max:100',
        ]);

        $buscar = trim((string) $request->input('buscar'));

        $query = $this->inscripcionesVigentes();
        if ($buscar !== '') {
        $terminos = preg_split(
        '/\s+/u',
        $buscar,
        -1,
        PREG_SPLIT_NO_EMPTY
        );

            $query->whereHas('alumno', function ($q) use ($terminos) {

                foreach ($terminos as $termino) {

                    $q->where(function ($campos) use ($termino) {

                        $campos
                            ->where('matricula', 'like', "%{$termino}%")
                            ->orWhere('nombres', 'like', "%{$termino}%")
                            ->orWhere('apellido_paterno', 'like', "%{$termino}%")
                            ->orWhere('apellido_materno', 'like', "%{$termino}%");

                    });
                }
            });
        }

        $inscripciones = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('constancias.index', compact(
            'inscripciones',
            'buscar'
        ));
    }

    public function show(Inscripcion $inscripcion)
    {
        $inscripcion = $this->inscripcionesVigentes()
            ->findOrFail($inscripcion->id);

        return view('constancias.show', compact(
            'inscripcion'
        ));
    }

    public function pdf(
        Request $request,
        Inscripcion $inscripcion
    ) {
        $inscripcion = $this->inscripcionesVigentes()
            ->findOrFail($inscripcion->id);

        $alumno = $inscripcion->alumno;
        $grupo = $inscripcion->grupo;
        $ciclo = $grupo->cicloEscolar;

        $fecha = now()->format('d/m/Y');

        $nombreCompleto = trim(implode(' ', array_filter([
            $alumno->nombres,
            $alumno->apellido_paterno,
            $alumno->apellido_materno,
        ])));

        $pdf = Pdf::loadView('constancias.pdf', compact(
            'inscripcion',
            'alumno',
            'grupo',
            'ciclo',
            'fecha',
            'nombreCompleto'
        ))->setPaper('letter', 'portrait');

        $archivo = 'constancia-' . $inscripcion->id . '.pdf';

        $respuesta = $request->boolean('descargar')
            ? $pdf->download($archivo)
            : $pdf->stream($archivo);

        $respuesta->headers->set(
            'Cache-Control',
            'private, no-store, max-age=0'
        );

        return $respuesta;
    }
}
