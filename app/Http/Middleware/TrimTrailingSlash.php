<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * El frontend consume la API construida originalmente con Django REST
 * Framework, cuyo DefaultRouter expone todas las rutas con slash final
 * (p. ej. /api/productos/). Esta normalización evita 404 cuando llegan
 * peticiones con esa convención.
 */
class TrimTrailingSlash
{
    public function handle(Request $request, Closure $next)
    {
        $path = $request->getPathInfo();

        if ($path !== '/' && str_ends_with($path, '/')) {
            $uri = rtrim($request->getRequestUri(), '/');
            $request->server->set('REQUEST_URI', $uri === '' ? '/' : $uri);
            $request = Request::createFromBase($request);
        }

        return $next($request);
    }
}
