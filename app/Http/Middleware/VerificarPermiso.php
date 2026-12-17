<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermiso
{
    public function handle(
        Request $request,
        Closure $next,
        string $permiso
    ): Response {
        $usuario = $request->user();

        // Verificar autenticación
        if (!$usuario) {
            return redirect()->route('login');
        }

        // Verificar que la cuenta esté activa
        if (!$usuario->activo) {
            abort(403, 'Tu cuenta está desactivada.');
        }

        // Verificar permiso mediante roles activos
        if (!$usuario->hasPermission($permiso)) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return $next($request);
    }
}
