<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AlertaConsumoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LecturaController;
use App\Http\Controllers\MedidorController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/alertas', [AlertaConsumoController::class, 'index'])->name('alertas.index');
    Route::resource('medidores', MedidorController::class)
        ->except('show')
        ->parameters(['medidores' => 'medidor']);
    Route::resource('lecturas', LecturaController::class)
        ->except('show')
        ->parameters(['lecturas' => 'lectura']);
    Route::middleware('administrator')->group(function (): void {
        Route::resource('usuarios', UsuarioController::class)
            ->except('show')
            ->parameters(['usuarios' => 'usuario']);
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
