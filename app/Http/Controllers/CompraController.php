<?php

namespace App\Http\Controllers;

use App\Http\Requests\RealizarCompraRequest;
use App\Models\Transacao;
use App\Servicos\CompraServico;
use App\Servicos\ReembolsoServico;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CompraController extends Controller
{
    public function __construct(
        private readonly CompraServico $compraServico,
        private readonly ReembolsoServico $reembolsoServico
    ) {
    }

    public function criar(RealizarCompraRequest $request): JsonResponse
    {
        try {
            $transacao = $this->compraServico->criarCompra($request->validated());

            return response()->json([
                'transacao' => $transacao,
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            return response()->json([
                'mensagem' => 'Nenhum gateway conseguiu processar o pagamento.',
                'detalhe' => $e->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    public function listar(): JsonResponse
    {
        $transacoes = Transacao::with(['cliente', 'gateway'])->paginate();

        return response()->json($transacoes);
    }

    public function mostrar(Transacao $transacao): JsonResponse
    {
        $transacao->load(['cliente', 'gateway', 'produtos']);

        return response()->json($transacao);
    }

    public function reembolsar(Transacao $transacao): JsonResponse
    {
        $transacao = $this->reembolsoServico->reembolsar($transacao);

        return response()->json([
            'transacao' => $transacao,
        ]);
    }
}