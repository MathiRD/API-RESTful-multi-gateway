<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    public function index(): JsonResponse
    {
        $clientes = Cliente::paginate();

        return response()->json($clientes);
    }

    public function show(Cliente $cliente): JsonResponse
    {
        $cliente->load(['transacoes.gateway', 'transacoes.produtos']);

        return response()->json($cliente);
    }
}