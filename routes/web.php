<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('connexion', [LoginController::class, 'create'])->name('login');
    Route::post('connexion', [LoginController::class, 'store']);
});

Route::post('deconnexion', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Invitation membres (page publique, sans auth)
Route::get('membres/accepter/{token}', [MembreController::class, 'accepterForm'])->name('membres.invitation');
Route::post('membres/accepter/{token}', [MembreController::class, 'accepter'])->name('membres.accepter');

// Zone protegee — admin IAM uniquement
Route::middleware(['auth', 'iam.admin', 'iam.notblocked'])->group(function () {

    Route::get('/', DashboardController::class)->name('dashboard');

    // Roles
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Utilisateurs
    Route::get('utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
    Route::post('utilisateurs', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
    Route::put('utilisateurs/{utilisateur}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
    Route::delete('utilisateurs/{utilisateur}', [UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');
    Route::delete('utilisateurs/{id}/force', [UtilisateurController::class, 'forceDestroy'])->name('utilisateurs.force-destroy');
    Route::post('utilisateurs/{utilisateur}/bloquer', [UtilisateurController::class, 'bloquer'])->name('utilisateurs.bloquer');
    Route::post('utilisateurs/{utilisateur}/debloquer', [UtilisateurController::class, 'debloquer'])->name('utilisateurs.debloquer');
    Route::post('utilisateurs/{utilisateur}/renvoyer-activation', [UtilisateurController::class, 'renvoyerActivation'])->name('utilisateurs.activation.resend');

    // Membres du site vitrine
    Route::get('membres', [MembreController::class, 'index'])->name('membres.index');
    Route::post('membres/inviter', [MembreController::class, 'inviter'])->name('membres.inviter');
    Route::put('membres/{membre}', [MembreController::class, 'update'])->name('membres.update');
    Route::delete('membres/{membre}', [MembreController::class, 'destroy'])->name('membres.destroy');
});
