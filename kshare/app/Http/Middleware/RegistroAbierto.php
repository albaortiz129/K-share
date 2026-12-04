<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistroAbierto
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ocultar el enlace no basta: la misma regla protege el envio del formulario.
        abort_unless(config('kshare.registro_abierto'), 403, "El registro p\u{00FA}blico est\u{00E1} cerrado.");

        return $next($request);
    }
}
