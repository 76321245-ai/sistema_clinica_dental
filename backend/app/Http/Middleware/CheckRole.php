<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Verifica que el usuario autenticado posea uno de los roles permitidos.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'No autenticado. Debe iniciar sesión para acceder.',
                ], 401);
            }

            return redirect()->route('login');
        }

        $rolUsuario = $user->rol ?? '';

        if (!in_array($rolUsuario, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Acceso denegado. No tiene permisos para acceder a este recurso.',
                ], 403);
            }

            abort(403, 'Acceso denegado. No tiene autorización para acceder a esta sección.');
        }

        return $next($request);
    }
}
