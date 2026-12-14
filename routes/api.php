<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\PedidoController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

$registerApiRoutes = function (): void {
    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/login', [AuthController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('login');

        Route::get('/estado', fn () => response()->json([
            'ok' => true,
            'fecha' => now()->toISOString(),
        ]))->name('estado');

        Route::middleware(['auth:sanctum', EnsureUserIsAdmin::class])->group(function () {
            Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
            Route::apiResource('productos', ProductoController::class);
            Route::apiResource('clientes', ClienteController::class)
                ->only(['index', 'store', 'show']);
            Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
            Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
            Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'updateStatus'])
                ->name('pedidos.estado');
        });
    });
};

Route::prefix('v1')->name('api.v1.')->group($registerApiRoutes);
Route::name('api.')->group($registerApiRoutes);
