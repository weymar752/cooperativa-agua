<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiBasic
{
    public function handle(Request $request, Closure $next): Response
    {
        $correo = $request->getUser();
        $password = $request->getPassword();

        if (
            $correo === null
            || $password === null
            || ! Auth::once([
                'correo' => $correo,
                'password' => $password,
                'estado' => 'activo',
            ])
        ) {
            return response()->json([
                'message' => 'Autenticación requerida. Envía correo y contraseña con HTTP Basic Auth.',
            ], 401, [
                'WWW-Authenticate' => 'Basic realm="Cooperativa de Agua API"',
            ]);
        }

        return $next($request);
    }
}
