<?php

namespace Tests\Feature;

use App\Models\Gateway;
use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GatewayFallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_quando_gateway_1_falha_tenta_gateway_2(): void
    {
        Gateway::factory()->create([
            'name' => 'gateway_1',
            'is_active' => true,
            'priority' => 1,
        ]);

        $gateway2 = Gateway::factory()->create([
            'name' => 'gateway_2',
            'is_active' => true,
            'priority' => 2,
        ]);

        $produto = Produto::factory()->create([
            'amount' => 1500,
        ]);

        Http::fake([
            '*/login' => Http::response(['token' => 'token_fake'], 200),
            '*/transactions' => Http::response(['mensagem' => 'erro'], 500),
            '*/transacoes' => Http::response(['id' => 'def456'], 200),
        ]);

        $resposta = $this->postJson('/api/compras', [
            'cliente' => [
                'nome' => 'Fulano',
                'email' => 'fulano@example.com',
            ],
            'cartao' => [
                'numero' => '5569000000006063',
                'cvv' => '010',
            ],
            'itens' => [
                ['produto_id' => $produto->id, 'quantidade' => 1],
            ],
        ]);

        $resposta->assertStatus(201);

        $this->assertDatabaseHas('transactions', [
            'external_id' => 'def456',
            'gateway_id' => $gateway2->id,
        ]);
    }
}