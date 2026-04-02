<?php

use App\Http\Controllers\WebTicketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [WebTicketController::class, 'dashboard'])
            ->name('dashboard');

    // Tickets
    Route::get('/tickets',         [WebTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create',  [WebTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets',        [WebTicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{id}',    [WebTicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{id}',    [WebTicketController::class, 'update'])->name('tickets.update');

    // Admin
    Route::get('/admin/usuarios', function() {
        $usuarios = \App\Models\User::with('roles')->get();
        return view('admin.usuarios', compact('usuarios'));
    })->name('admin.usuarios');

    // Profile de Breeze
    Route::get('/profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
