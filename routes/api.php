<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::apiResources([
        'clients' => ClientController::class,
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Al no especificar el guard (auth), Laravel usa el guard por defecto (web)
Route::middleware('auth.jwt')->group(function () {
    Route::get('/clients', [ClientController::class, 'index']);
});
