<?php

namespace App\Servicos;

use App\Gateways\GatewayDoisServico;
use App\Gateways\GatewayUmServico;
use App\Models\Gateway;
use App\Models\Transacao;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ReembolsoServico
{
    public function reembolsar(Transacao $transacao): Transacao
    {
        if ($transacao->status === 'reembolsada') {
            throw new RuntimeException('Transação já está reembolsada.');
        }

        $gateway = $transacao->gateway;

        if (! $gateway) {
            throw new RuntimeException('Gateway não encontrado para a transação.');
        }

        $servico = $this->resolverServicoGateway($gateway);

        $servico->reembolsarTransacao($transacao->external_id);

        return DB::transaction(function () use ($transacao) {
            $transacao->marcarComoReembolsada();

            Log::info('Transação reembolsada com sucesso', [
                'transacao_id' => $transacao->id,
            ]);

            return $transacao->fresh(['cliente', 'gateway', 'produtos']);
        });
    }

    private function resolverServicoGateway(Gateway $gateway)
    {
        return match ($gateway->name) {
            'gateway_1' => app(GatewayUmServico::class),
            'gateway_2' => app(GatewayDoisServico::class),
            default => throw new RuntimeException('Gateway não suportado: ' . $gateway->name),
        };
    }
}