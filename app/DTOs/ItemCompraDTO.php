<?php

namespace App\DTOs;

class ItemCompraDTO
{
    public function __construct(
        public readonly int $produtoId,
        public readonly int $quantidade,
        public readonly int $valorUnitario
    ) {
    }

    public function valorTotal(): int
    {
        return $this->valorUnitario * $this->quantidade;
    }
}