<?php

namespace App\Http\Middleware;

use App\Enums\RegraUsuarioEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario) {
            return response()->json(['mensagem' => 'Não autenticado.'], 401);
        }

        $rolesValidos = $roles ?: RegraUsuarioEnum::todos();

        if (! in_array($usuario->role, $rolesValidos, true)) {
            return response()->json(['mensagem' => 'Usuário sem permissão para acessar este recurso.'], 403);
        }

        return $next($request);
    }
}