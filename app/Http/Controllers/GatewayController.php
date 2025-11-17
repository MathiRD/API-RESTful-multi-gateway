<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarPrioridadeGatewayRequest;
use App\Models\Gateway;
use Illuminate\Http\JsonResponse;

class GatewayController extends Controller
{
    public function index(): JsonResponse
    {
        $gateways = Gateway::orderBy('priority')->get();

        return response()->json($gateways);
    }

    public function ativar(Gateway $gateway): JsonResponse
    {
        $gateway->is_active = true;
        $gateway->save();

        return response()->json($gateway);
    }

    public function desativar(Gateway $gateway): JsonResponse
    {
        $gateway->is_active = false;
        $gateway->save();

        return response()->json($gateway);
    }

    public function atualizarPrioridade(AtualizarPrioridadeGatewayRequest $request, Gateway $gateway): JsonResponse
    {
        $gateway->priority = $request->validated()['prioridade'];
        $gateway->save();

        return response()->json($gateway);
    }
}