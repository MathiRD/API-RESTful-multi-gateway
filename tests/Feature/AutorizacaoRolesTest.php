<?php

namespace Tests\Feature;

use App\Enums\RegraUsuarioEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AutorizacaoRolesTest extends TestCase
{
    use RefreshDatabase;

    private function autenticarComo(RegraUsuarioEnum $role): string
    {
        $usuario = User::factory()->create([
            'email' => strtolower($role->value) . '@teste.com',
            'password' => Hash::make('senha123'),
            'role' => $role->value,
        ]);

        $resposta = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => 'senha123',
        ]);

        return $resposta->json('token');
    }

    public function test_usuario_nao_pode_gerenciar_produtos(): void
    {
        $token = $this->autenticarComo(RegraUsuarioEnum::USER);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/produtos', [
                'name' => 'Teste',
                'amount' => 1000,
            ])
            ->assertStatus(403);
    }

    public function test_finance_pode_gerenciar_produtos(): void
    {
        $token = $this->autenticarComo(RegraUsuarioEnum::FINANCE);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/produtos', [
                'name' => 'Teste',
                'amount' => 1000,
            ])
            ->assertStatus(201);
    }
}