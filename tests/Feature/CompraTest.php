<?php

namespace Tests\Feature;

use App\Models\Gateway;
use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CompraTest extends TestCase
{
    use RefreshDatabase;

    public function test_criar_compra_com_sucesso_em_gateway_1(): void
    {
        Gateway::factory()->create([
            'name' => 'gateway_1',
            'is_active' => true,
            'priority' => 1,
        ]);

        Gateway::factory()->create([
            'name' => 'gateway_2',
            'is_active' => true,
            'priority' => 2,
        ]);

        $produto = Produto::factory()->create([
            'amount' => 1000,
        ]);

        Http::fake([
            '*/login' => Http::response(['token' => 'token_fake'], 200),
            '*/transactions' => Http::response(['id' => 'abc123'], 200),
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
                ['produto_id' => $produto->id, 'quantidade' => 2],
            ],
        ]);

        $resposta
            ->assertStatus(201)
            ->assertJsonStructure(['transacao' => ['id', 'client_id', 'gateway_id']]);

        $this->assertDatabaseHas('transactions', [
            'external_id' => 'abc123',
            'amount' => 2000,
        ]);
    }
}