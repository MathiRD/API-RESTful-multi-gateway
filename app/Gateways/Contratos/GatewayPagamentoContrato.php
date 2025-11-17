<?php

namespace App\Gateways\Contratos;

use App\DTOs\DadosCompraDTO;

interface GatewayPagamentoContrato
{
    public function nome(): string;

    public function criarTransacao(DadosCompraDTO $dadosCompra): string;

    public function reembolsarTransacao(string $idExterno): void;
}