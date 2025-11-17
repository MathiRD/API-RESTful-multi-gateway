<?php

namespace Tests\Feature;

use App\Enums\RegraUsuarioEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_retorna_token_quando_credenciais_corretas(): void
    {
        $usuario = User::factory()->create([
            'email' => 'admin@teste.com',
            'password' => Hash::make('senha123'),
            'role' => RegraUsuarioEnum::ADMIN->value,
        ]);

        $resposta = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => 'senha123',
        ]);

        $resposta
            ->assertStatus(200)
            ->assertJsonStructure(['usuario', 'token']);
    }

    public function test_login_nao_autoriza_credenciais_invalidas(): void
    {
        $this->postJson('/api/login', [
            'email' => 'naoexiste@teste.com',
            'password' => 'senhaerrada',
        ])->assertStatus(401);
    }
}