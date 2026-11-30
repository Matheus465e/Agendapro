<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// --- GRUPO 1: Usuários Logados e Ativos (Acessível por USER e ADMIN) ---
Route::middleware(['auth', 'verified', 'active'])->group(function () {

    // Dashboard Geral
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active'])
    ->name('dashboard');

    // Perfil (Qualquer usuário logado pode editar o seu próprio)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth', 'active'])->group(function () {
    // Rota para o PDF (Deve vir antes do resource para não confundir com o ID)
    Route::get('/contacts/export/pdf', [ContactController::class, 'exportPdf'])->name('contacts.pdf');


    Route::resource('contacts', ContactController::class);
});
    // Agenda de Contatos (Cada um vê o seu)
    Route::resource('contacts', ContactController::class);
});

// --- GRUPO 2: Somente Administradores ---
Route::middleware(['auth', 'active', 'is_admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
});

require __DIR__.'/auth.php';