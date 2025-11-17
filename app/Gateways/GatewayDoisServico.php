<?php

namespace App\Gateways;

use App\DTOs\DadosCompraDTO;
use App\Gateways\Contratos\GatewayPagamentoContrato;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GatewayDoisServico implements GatewayPagamentoContrato
{
    private string $baseUrl;
    private string $authToken;
    private string $authSecret;

    public function __construct()
    {
        $config = config('gateways.gateway_2');
        $this->baseUrl = rtrim($config['base_url'], '/');
        $this->authToken = $config['auth_token'];
        $this->authSecret = $config['auth_secret'];
    }

    public function nome(): string
    {
        return 'gateway_2';
    }

    public function criarTransacao(DadosCompraDTO $dadosCompra): string
    {
        $resposta = Http::withHeaders([
            'Gateway-Auth-Token' => $this->authToken,
            'Gateway-Auth-Secret' => $this->authSecret,
        ])->post($this->baseUrl . '/transacoes', [
            'valor' => $dadosCompra->valorTotal(),
            'nome' => $dadosCompra->nomeCliente,
            'email' => $dadosCompra->emailCliente,
            'numeroCartao' => $dadosCompra->numeroCartao,
            'cvv' => $dadosCompra->cvv,
        ]);

        if (! $resposta->successful()) {
            throw new RuntimeException('Gateway 2 falhou ao criar transação.');
        }

        $json = $resposta->json();

        $id = $json['id'] ?? $json['transacao']['id'] ?? null;

        if (! $id) {
            throw new RuntimeException('Gateway 2 retornou resposta inválida ao criar transação.');
        }

        return (string) $id;
    }

    public function reembolsarTransacao(string $idExterno): void
    {
        $resposta = Http::withHeaders([
            'Gateway-Auth-Token' => $this->authToken,
            'Gateway-Auth-Secret' => $this->authSecret,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/transacoes/reembolso', [
            'id' => $idExterno,
        ]);

        if (! $resposta->successful()) {
            throw new RuntimeException('Gateway 2 falhou ao reembolsar transação.');
        }
    }
}