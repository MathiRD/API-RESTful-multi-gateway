<?php

namespace App\DTOs;

class DadosCompraDTO
{
    
    public function __construct(
        public readonly string $nomeCliente,
        public readonly string $emailCliente,
        public readonly string $numeroCartao,
        public readonly string $cvv,
        public readonly array $itens
    ) {
    }

    public function valorTotal(): int
    {
        return array_reduce(
            $this->itens,
            fn (int $acumulado, ItemCompraDTO $item) => $acumulado + $item->valorTotal(),
            0
        );
    }

    public function ultimosDigitosCartao(): string
    {
        return substr($this->numeroCartao, -4);
    }
}