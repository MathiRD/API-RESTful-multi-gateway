<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        Produto::updateOrCreate(
            ['name' => 'Produto A'],
            ['amount' => 1000]
        );

        Produto::updateOrCreate(
            ['name' => 'Produto B'],
            ['amount' => 2000]
        );
    }
}