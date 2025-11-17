<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\GatewayController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\VerificarRole;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/compras', [CompraController::class, 'criar']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware(VerificarRole::class . ':ADMIN')->group(function () {
        Route::get('/gateways', [GatewayController::class, 'index']);
        Route::patch('/gateways/{gateway}/ativar', [GatewayController::class, 'ativar']);
        Route::patch('/gateways/{gateway}/desativar', [GatewayController::class, 'desativar']);
        Route::patch('/gateways/{gateway}/prioridade', [GatewayController::class, 'atualizarPrioridade']);
    });

    Route::middleware(VerificarRole::class . ':ADMIN,MANAGER')->group(function () {
        Route::apiResource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'usuario']);
    });

    Route::middleware(VerificarRole::class . ':ADMIN,MANAGER,FINANCE')->group(function () {
        Route::apiResource('produtos', ProdutoController::class)->parameters(['produtos' => 'produto']);
    });

    Route::middleware(VerificarRole::class . ':ADMIN,MANAGER,FINANCE,USER')->group(function () {
        Route::get('/clientes', [ClienteController::class, 'index']);
        Route::get('/clientes/{cliente}', [ClienteController::class, 'show']);

        Route::get('/compras', [CompraController::class, 'listar']);
        Route::get('/compras/{transacao}', [CompraController::class, 'mostrar']);
    });

    Route::middleware(VerificarRole::class . ':ADMIN,FINANCE')->group(function () {
        Route::post('/compras/{transacao}/reembolso', [CompraController::class, 'reembolsar']);
    });
});