<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\VendaController;

Route::prefix('produtos')->group(function () {
    Route::get('/', [ProdutoController::class, 'index']);
    Route::post('/', [ProdutoController::class, 'store']);
    Route::get('/{id}', [ProdutoController::class, 'show']);
});

Route::prefix('compras')->group(function () {
    Route::get('/', [CompraController::class, 'index']);
    Route::post('/', [CompraController::class, 'store']);
    Route::get('/{id}', [CompraController::class, 'show']);
});

Route::prefix('vendas')->group(function () {
    Route::get('/', [VendaController::class, 'index']);
    Route::post('/', [VendaController::class, 'store']);
    Route::get('/{id}', [VendaController::class, 'show']);
    Route::post('/{id}/cancelar', [VendaController::class, 'cancelar']);
});
