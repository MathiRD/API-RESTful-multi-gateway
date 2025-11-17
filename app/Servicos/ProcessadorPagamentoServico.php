<?php

namespace App\Servicos;

use App\DTOs\DadosCompraDTO;
use App\Gateways\Contratos\GatewayPagamentoContrato;
use App\Gateways\GatewayDoisServico;
use App\Gateways\GatewayUmServico;
use App\Models\Gateway;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ProcessadorPagamentoServico
{
    
    public function processar(DadosCompraDTO $dadosCompra): array
    {
        $gateways = Gateway::query()
            ->where('is_active', true)
            ->orderBy('priority')
            ->get();

        if ($gateways->isEmpty()) {
            throw new RuntimeException('Nenhum gateway ativo cadastrado.');
        }

        $ultimoErro = null;

        foreach ($gateways as $gatewayModelo) {
            try {
                $servico = $this->resolverServicoGateway($gatewayModelo);
                $idExterno = $servico->criarTransacao($dadosCompra);

                return [
                    'gateway' => $gatewayModelo,
                    'id_externo' => $idExterno,
                ];
            } catch (\Throwable $e) {
                $ultimoErro = $e;
                Log::warning('Falha ao processar pagamento em gateway', [
                    'gateway' => $gatewayModelo->name,
                    'erro' => $e->getMessage(),
                ]);
            }
        }

        if ($ultimoErro) {
            throw new RuntimeException('Nenhum gateway conseguiu processar o pagamento.');
        }

        throw new RuntimeException('Falha desconhecida ao processar pagamento.');
    }

    private function resolverServicoGateway(Gateway $gateway): GatewayPagamentoContrato
    {
        return match ($gateway->name) {
            'gateway_1' => app(GatewayUmServico::class),
            'gateway_2' => app(GatewayDoisServico::class),
            default => throw new RuntimeException('Gateway não suportado: ' . $gateway->name),
        };
    }
}