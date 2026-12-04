<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministradorEscolar
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!$request->session()->has('usuario')) {
            return redirect()->route('login');
        }

        if ($request->session()->get('rol') !== 'Administrador') {
            return redirect()->route('pagos');
        }

        return $next($request);
    }
}