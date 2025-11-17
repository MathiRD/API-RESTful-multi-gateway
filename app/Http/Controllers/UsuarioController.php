<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalvarUsuarioRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        $usuarios = User::query()
            ->select('id', 'nome', 'email', 'role', 'created_at')
            ->paginate();

        return response()->json($usuarios);
    }

    public function store(SalvarUsuarioRequest $request): JsonResponse
    {
        $dados = $request->validated();

        $usuario = User::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
            'role' => $dados['role'],
        ]);

        return response()->json($usuario, 201);
    }

    public function show(User $usuario): JsonResponse
    {
        return response()->json($usuario);
    }

    public function update(SalvarUsuarioRequest $request, User $usuario): JsonResponse
    {
        $dados = $request->validated();

        $usuario->nome = $dados['nome'];
        $usuario->email = $dados['email'];
        $usuario->role = $dados['role'];

        if (! empty($dados['password'])) {
            $usuario->password = Hash::make($dados['password']);
        }

        $usuario->save();

        return response()->json($usuario);
    }

    public function destroy(User $usuario): JsonResponse
    {
        $usuario->delete();

        return response()->json([], 204);
    }
}