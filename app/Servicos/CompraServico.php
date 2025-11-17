<?php

namespace App\Servicos;

use App\DTOs\DadosCompraDTO;
use App\DTOs\ItemCompraDTO;
use App\Enums\StatusTransacaoEnum;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Transacao;
use App\Models\TransacaoProduto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompraServico
{
    public function __construct(
        private readonly ProcessadorPagamentoServico $processadorPagamentoServico
    ) {
    }

    
    public function criarCompra(array $dadosValidados): Transacao
    {
        $cliente = $this->obterOuCriarCliente(
            $dadosValidados['cliente']['nome'],
            $dadosValidados['cliente']['email']
        );

        $itensDto = $this->montarItensDto($dadosValidados['itens']);
        $dadosCompraDto = new DadosCompraDTO(
            nomeCliente: $cliente->name,
            emailCliente: $cliente->email,
            numeroCartao: $dadosValidados['cartao']['numero'],
            cvv: $dadosValidados['cartao']['cvv'],
            itens: $itensDto
        );

        $resultadoGateway = $this->processadorPagamentoServico->processar($dadosCompraDto);

        return DB::transaction(function () use ($cliente, $dadosCompraDto, $resultadoGateway) {
            $transacao = Transacao::create([
                'client_id' => $cliente->id,
                'gateway_id' => $resultadoGateway['gateway']->id,
                'external_id' => $resultadoGateway['id_externo'],
                'status' => StatusTransacaoEnum::APROVADA->value,
                'amount' => $dadosCompraDto->valorTotal(),
                'card_last_numbers' => $dadosCompraDto->ultimosDigitosCartao(),
            ]);

            foreach ($dadosCompraDto->itens as $itemDto) {
                TransacaoProduto::create([
                    'transaction_id' => $transacao->id,
                    'product_id' => $itemDto->produtoId,
                    'quantity' => $itemDto->quantidade,
                    'unit_amount' => $itemDto->valorUnitario,
                ]);
            }

            return $transacao->load(['cliente', 'gateway', 'produtos']);
        });
    }

    private function obterOuCriarCliente(string $nome, string $email): Cliente
    {
        return Cliente::firstOrCreate(
            ['email' => $email],
            ['name' => $nome]
        );
    }

    
    private function montarItensDto(array $itens): array
    {
        $idsProdutos = array_column($itens, 'produto_id');

        $produtos = Produto::query()
            ->whereIn('id', $idsProdutos)
            ->get()
            ->keyBy('id');

        $itensDto = [];

        foreach ($itens as $item) {
            $produto = $produtos->get($item['produto_id']);

            if (! $produto) {
                throw ValidationException::withMessages([
                    'itens' => ['Produto inválido: ' . $item['produto_id']],
                ]);
            }

            $itensDto[] = new ItemCompraDTO(
                produtoId: $produto->id,
                quantidade: $item['quantidade'],
                valorUnitario: $produto->amount
            );
        }

        return $itensDto;
    }
}