<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlatController;
use Illuminate\Support\Facades\Route;

// La page de connexion est la première page du site
Route::get('/', [AuthController::class, 'afficher'])->name('accueil');

// Connexion (limitée à 10 tentatives par minute)
Route::post('/connexion', [AuthController::class, 'connecter'])
    ->middleware('throttle:10,1')
    ->name('connexion');

// Déconnexion
Route::post('/deconnexion', [AuthController::class, 'deconnecter'])
    ->middleware('auth')
    ->name('deconnexion');

// Personnel et Administrateur
Route::middleware(['auth', 'backoffice'])->group(function () {

    Route::get('/menu', [PlatController::class, 'liste'])
        ->name('menu.liste');

    Route::patch('/admin/plats/{plat}/disponibilite', [PlatController::class, 'basculerDisponibilite'])
        ->name('plats.disponibilite');
});

// Administrateur uniquement
Route::prefix('admin/plats')
    ->middleware(['auth', 'backoffice:admin'])
    ->group(function () {

        Route::post('/', [PlatController::class, 'enregistrer'])
            ->name('plats.enregistrer');

        Route::get('/{plat}/modifier', [PlatController::class, 'modifier'])
            ->name('plats.modifier');

        Route::put('/{plat}', [PlatController::class, 'mettreAJour'])
            ->name('plats.mettre_a_jour');

        Route::delete('/{plat}', [PlatController::class, 'supprimer'])
            ->name('plats.supprimer');
    });
