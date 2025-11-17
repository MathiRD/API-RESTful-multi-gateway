<?php

namespace App\Gateways;

use App\DTOs\DadosCompraDTO;
use App\Gateways\Contratos\GatewayPagamentoContrato;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GatewayUmServico implements GatewayPagamentoContrato
{
    private string $baseUrl;
    private string $email;
    private string $token;

    public function __construct()
    {
        $config = config('gateways.gateway_1');
        $this->baseUrl = rtrim($config['base_url'], '/');
        $this->email = $config['email'];
        $this->token = $config['token'];
    }

    public function nome(): string
    {
        return 'gateway_1';
    }

    private function obterTokenAutenticacao(): string
    {
        $respostaLogin = Http::post($this->baseUrl . '/login', [
            'email' => $this->email,
            'token' => $this->token,
        ]);

        if (! $respostaLogin->successful()) {
            throw new RuntimeException('Gateway 1 indisponível na autenticação.');
        }

        $json = $respostaLogin->json();

        $token = $json['token'] ?? null;

        if (! $token) {
            throw new RuntimeException('Gateway 1 retornou resposta inválida na autenticação.');
        }

        return $token;
    }

    public function criarTransacao(DadosCompraDTO $dadosCompra): string
    {
        $token = $this->obterTokenAutenticacao();

        $resposta = Http::withToken($token)->post($this->baseUrl . '/transactions', [
            'amount' => $dadosCompra->valorTotal(),
            'name' => $dadosCompra->nomeCliente,
            'email' => $dadosCompra->emailCliente,
            'cardNumber' => $dadosCompra->numeroCartao,
            'cvv' => $dadosCompra->cvv,
        ]);

        if (! $resposta->successful()) {
            throw new RuntimeException('Gateway 1 falhou ao criar transação.');
        }

        $json = $resposta->json();

        $id = $json['id'] ?? $json['transaction']['id'] ?? null;

        if (! $id) {
            throw new RuntimeException('Gateway 1 retornou resposta inválida ao criar transação.');
        }

        return (string) $id;
    }

    public function reembolsarTransacao(string $idExterno): void
    {
        $token = $this->obterTokenAutenticacao();

        $resposta = Http::withToken($token)
            ->post($this->baseUrl . '/transactions/' . $idExterno . '/charge_back');

        if (! $resposta->successful()) {
            throw new RuntimeException('Gateway 1 falhou ao reembolsar transação.');
        }
    }
}