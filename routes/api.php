<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Rutas protegidas con JWT
Route::middleware('auth:api')->group(function () {
    Route::post('/logout',       [AuthController::class, 'logout']);
    Route::get('/me',            [AuthController::class, 'me']);

    // CRUD Tickets
    Route::get('/tickets',       [TicketController::class, 'index']);
    Route::post('/tickets',      [TicketController::class, 'store']);
    Route::get('/tickets/{id}',  [TicketController::class, 'show']);
    Route::put('/tickets/{id}',  [TicketController::class, 'update']);
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
});
