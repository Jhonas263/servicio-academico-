<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Pago;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $rol = $request->user()?->rol ?? 'administrador';

        $stats = [
            'alumnos_activos' => Alumno::where('estatus', 'Activo')->count(),
            'docentes_activos' => Docente::where('estatus', 'Activo')->count(),
            'pagos_pendientes' => Pago::whereIn('estatus', ['Pendiente', 'Vencido'])->count(),
            'total_recaudado' => Pago::where('estatus', 'Pagado')->sum('importe'),
        ];

        return view('dashboard.index', compact('rol', 'stats'));
    }
}
