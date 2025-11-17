<?php

namespace Tests\Feature;

use App\Enums\RegraUsuarioEnum;
use App\Models\Cliente;
use App\Models\Gateway;
use App\Models\Transacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReembolsoTest extends TestCase
{
    use RefreshDatabase;

    public function test_reembolso_sucesso_por_usuario_finance(): void
    {
        $usuario = User::factory()->create([
            'email' => 'finance@teste.com',
            'password' => Hash::make('senha123'),
            'role' => RegraUsuarioEnum::FINANCE->value,
        ]);

        $gateway = Gateway::factory()->create([
            'name' => 'gateway_1',
            'is_active' => true,
            'priority' => 1,
        ]);

        $cliente = Cliente::factory()->create();

        $transacao = Transacao::create([
            'client_id' => $cliente->id,
            'gateway_id' => $gateway->id,
            'external_id' => 'abc123',
            'status' => 'aprovada',
            'amount' => 1000,
            'card_last_numbers' => '6063',
        ]);

        Http::fake([
            '*/login' => Http::response(['token' => 'token_fake'], 200),
            '*/charge_back' => Http::response(['status' => 'ok'], 200),
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => 'senha123',
        ])->json();

        $token = $login['token'];

        $resposta = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/compras/' . $transacao->id . '/reembolso');

        $resposta->assertStatus(200);

        $this->assertDatabaseHas('transactions', [
            'id' => $transacao->id,
            'status' => 'reembolsada',
        ]);
    }
}