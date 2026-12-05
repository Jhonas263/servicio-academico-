<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Pago;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'alumnos' => Alumno::where('estatus', 'Activo')->count(),
            'docentes' => Docente::where('estatus', 'Activo')->count(),
            'grupos' => Grupo::count(),
            'materias' => Materia::where('activa', true)->count(),
            'recaudado' => Pago::where('estatus', 'Pagado')->sum('importe'),
            'pendiente' => Pago::whereIn('estatus', ['Pendiente', 'Vencido'])->sum('importe'),
        ];

        return view('dashboard.index', compact('user', 'stats'));
    }
}
