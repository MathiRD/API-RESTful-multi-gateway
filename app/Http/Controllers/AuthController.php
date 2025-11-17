<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $dados = $request->validated();

        $usuario = User::where('email', $dados['email'])->first();

        if (! $usuario || ! Hash::check($dados['password'], $usuario->password)) {
            return response()->json(['mensagem' => 'Credenciais inválidas.'], 401);
        }

        $token = $usuario->createToken('api')->plainTextToken;

        return response()->json([
            'usuario' => [
                'id' => $usuario->id,
                'nome' => $usuario->nome,
                'email' => $usuario->email,
                'role' => $usuario->role,
            ],
            'token' => $token,
        ]);
    }
}