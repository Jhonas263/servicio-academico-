<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        abort_unless(
            $user->tieneRol(...$roles),
            403,
            'No tienes permisos para acceder a este módulo.'
        );

        return $next($request);
    }
}
