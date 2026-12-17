<?php

namespace App\Http\Middleware;

use App\Models\RegistroAuditoria;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RegistrarAuditoria
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $response = $next($request);

        if (
            $user
            && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && $response->getStatusCode() < 400
        ) {
            $route = $request->route();
            $entity = null;
            $entityId = null;

            foreach ($route?->parameters() ?? [] as $parameterName => $value) {
                if (is_object($value) && method_exists($value, 'getKey')) {
                    $entity = class_basename($value);
                    $entityId = $value->getKey();
                    break;
                }

                if (is_scalar($value) && is_numeric($value)) {
                    $entity = Str::studly($parameterName);
                    $entityId = (int) $value;
                    break;
                }
            }

            RegistroAuditoria::create([
                'usuario_id' => $user->id,
                'metodo' => $request->method(),
                'ruta' => $route?->getName() ?? $request->path(),
                'entidad' => $entity,
                'entidad_id' => $entityId,
                'codigo_respuesta' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }
}
