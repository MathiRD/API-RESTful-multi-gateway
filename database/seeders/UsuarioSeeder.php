<?php

namespace Database\Seeders;

use App\Enums\RegraUsuarioEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@teste.com'],
            [
                'nome' => 'Admin',
                'password' => Hash::make('senha123'),
                'role' => RegraUsuarioEnum::ADMIN->value,
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@teste.com'],
            [
                'nome' => 'Manager',
                'password' => Hash::make('senha123'),
                'role' => RegraUsuarioEnum::MANAGER->value,
            ]
        );

        User::updateOrCreate(
            ['email' => 'finance@teste.com'],
            [
                'nome' => 'Finance',
                'password' => Hash::make('senha123'),
                'role' => RegraUsuarioEnum::FINANCE->value,
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario@teste.com'],
            [
                'nome' => 'Usuário',
                'password' => Hash::make('senha123'),
                'role' => RegraUsuarioEnum::USER->value,
            ]
        );
    }
}