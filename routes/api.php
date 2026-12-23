<?php

use App\Http\Controllers\Api\AlertaConsumoController;
use App\Http\Controllers\Api\LecturaController as ApiLecturaController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\MedidorController as ApiMedidorController;
use App\Http\Controllers\Api\UsuarioController as ApiUsuarioController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'store'])->name('api.login');

Route::name('api.')->middleware('api.basic')->group(function (): void {
    Route::apiResource('medidores', ApiMedidorController::class)
        ->except('destroy')
        ->parameters(['medidores' => 'medidor']);
    Route::delete('medidores/{medidor}', [ApiMedidorController::class, 'destroy'])
        ->middleware('administrator')
        ->name('medidores.destroy');

    Route::apiResource('lecturas', ApiLecturaController::class)->except('destroy');
    Route::delete('lecturas/{lectura}', [ApiLecturaController::class, 'destroy'])
        ->middleware('administrator')
        ->name('lecturas.destroy');

    Route::get('alertas', [AlertaConsumoController::class, 'index'])->name('alertas.index');

    Route::middleware('administrator')->group(function (): void {
        Route::apiResource('usuarios', ApiUsuarioController::class);
    });
});
