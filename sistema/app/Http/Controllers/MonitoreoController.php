<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MonitoreoController extends Controller
{
    public function index()
    {
        $ramTotalMb = 0;
        $ramUsadaMb = 0;
        $ramPorcentaje = 0;

        if (is_readable('/proc/meminfo')) {
            $meminfo = file_get_contents('/proc/meminfo');
            preg_match('/MemTotal:\s+(\d+)/', $meminfo, $totalMatch);
            preg_match('/MemAvailable:\s+(\d+)/', $meminfo, $availMatch);
            if (!empty($totalMatch[1]) && !empty($availMatch[1])) {
                $ramTotalMb = round($totalMatch[1] / 1024);
                $ramUsadaMb = round(($totalMatch[1] - $availMatch[1]) / 1024);
                $ramPorcentaje = $ramTotalMb > 0 ? round(($ramUsadaMb / $ramTotalMb) * 100, 1) : 0;
            }
        }

        $discoLibreGb = round(@disk_free_space('/') / 1073741824, 1);
        $discoTotalGb = round(@disk_total_space('/') / 1073741824, 1);
        $cpuLoad = function_exists('sys_getloadavg') ? sys_getloadavg()[0] : 0;

        $metricas = [
            'usuarios_totales' => User::count(),
            'usuarios_activos' => User::where('activo', true)->count(),
            'usuarios_2fa' => User::whereNotNull('two_factor_confirmed_at')->count(),
            'logins_exitosos' => DB::table('audit_logs')->where('evento', 'Login Exitoso')->count(),
            'logins_fallidos' => DB::table('audit_logs')->where('evento', 'Intento Fallido')->count(),
            'alumnos_activos' => Alumno::where('estatus', 'Activo')->count(),
            'pagos_registrados' => Pago::count(),
        ];

        $roles = User::select('rol', DB::raw('count(*) as total'))
            ->groupBy('rol')
            ->get();

        $bitacora = DB::table('audit_logs')
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        $logPath = storage_path('logs/laravel.log');
        $ultimosLogs = File::exists($logPath)
            ? implode("\n", array_slice(file($logPath), -12))
            : 'Sin errores registrados en laravel.log';

        return view('monitoreo.index', compact(
            'ramTotalMb', 'ramUsadaMb', 'ramPorcentaje',
            'discoLibreGb', 'discoTotalGb', 'cpuLoad',
            'metricas', 'roles', 'bitacora', 'ultimosLogs'
        ));
    }
}
