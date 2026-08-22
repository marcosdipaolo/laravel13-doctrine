<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'clients' => ClientController::class,
]);

Route::post('/register', [AuthController::class, 'register']);

// Al no especificar el guard (auth), Laravel usa el guard por defecto (web)
Route::middleware('auth')->group(function () {
    Route::get('/clients', [ClientController::class, 'index']);
});
