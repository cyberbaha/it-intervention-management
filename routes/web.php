<?php

use App\Http\Controllers\BaseDeConnaissanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Parc informatique (Équipements) — Administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:Administrateur'])
    ->prefix('admin/equipements')
    ->name('equipements.')
    ->group(function () {
        Route::get('/', [EquipementController::class, 'index'])->name('index');
        Route::get('/creer', [EquipementController::class, 'create'])->name('create');
        Route::post('/', [EquipementController::class, 'store'])->name('store');

        Route::get('/{equipement}', [EquipementController::class, 'show'])->where('equipement', '[0-9]+')->name('show');
        Route::get('/{equipement}/modifier', [EquipementController::class, 'edit'])->where('equipement', '[0-9]+')->name('edit');
        Route::put('/{equipement}', [EquipementController::class, 'update'])->where('equipement', '[0-9]+')->name('update');
        Route::delete('/{equipement}', [EquipementController::class, 'destroy'])->where('equipement', '[0-9]+')->name('destroy');
    });

/*
|--------------------------------------------------------------------------
| Parc informatique — consultation en lecture seule
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('equipements')
    ->name('equipements.lecture.')
    ->group(function () {
        Route::get('/', [EquipementController::class, 'lecture'])->name('index');
        Route::get('/{equipement}', [EquipementController::class, 'show'])->where('equipement', '[0-9]+')->name('fiche');
    });

/*
|--------------------------------------------------------------------------
| Demandes d'intervention (tous les utilisateurs connectés)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('interventions')
    ->name('interventions.')
    ->group(function () {
        Route::get('/', [InterventionController::class, 'index'])->name('index');
        Route::get('/creer', [InterventionController::class, 'create'])->name('create');
        Route::post('/', [InterventionController::class, 'store'])->name('store');

        Route::get('/{intervention}', [InterventionController::class, 'show'])->where('intervention', '[0-9]+')->name('show');
        Route::get('/{intervention}/modifier', [InterventionController::class, 'edit'])->where('intervention', '[0-9]+')->name('edit');
        Route::put('/{intervention}', [InterventionController::class, 'update'])->where('intervention', '[0-9]+')->name('update');
        Route::delete('/{intervention}', [InterventionController::class, 'destroy'])->where('intervention', '[0-9]+')->name('destroy');

        Route::put('/{intervention}/statut', [InterventionController::class, 'changeStatut'])
            ->where('intervention', '[0-9]+')
            ->middleware('role:Technicien,Administrateur')
            ->name('statut');

        Route::patch('/{intervention}/affecter', [InterventionController::class, 'reassigner'])
            ->where('intervention', '[0-9]+')
            ->middleware('role:Administrateur')
            ->name('affecter');

        Route::post('/{intervention}/actions', [InterventionController::class, 'storeAction'])
            ->where('intervention', '[0-9]+')
            ->middleware('role:Technicien,Administrateur')
            ->name('actions.store');
    });

/*
|--------------------------------------------------------------------------
| Interventions assignées (Technicien) & supervision (Administrateur)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:Technicien'])
    ->get('/technicien/interventions', [InterventionController::class, 'dashboard'])
    ->name('interventions.dashboard');

Route::middleware(['auth', 'verified', 'role:Administrateur'])
    ->get('/admin/interventions', [InterventionController::class, 'adminIndex'])
    ->name('interventions.supervision');

/*
|--------------------------------------------------------------------------
| Tableau de bord analytique de l'Administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:Administrateur'])
    ->get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.admin');

/*
|--------------------------------------------------------------------------
| Gestion des utilisateurs (Administrateur)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:Administrateur'])
    ->prefix('admin/utilisateurs')
    ->name('utilisateurs.')
    ->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/creer', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');

        Route::get('/{utilisateur}', [UserController::class, 'show'])->where('utilisateur', '[0-9]+')->name('show');
        Route::get('/{utilisateur}/modifier', [UserController::class, 'edit'])->where('utilisateur', '[0-9]+')->name('edit');
        Route::put('/{utilisateur}/role', [UserController::class, 'updateRole'])->where('utilisateur', '[0-9]+')->name('role');
        Route::put('/{utilisateur}', [UserController::class, 'update'])->where('utilisateur', '[0-9]+')->name('update');
        Route::delete('/{utilisateur}', [UserController::class, 'destroy'])->where('utilisateur', '[0-9]+')->name('destroy');
    });

/*
|--------------------------------------------------------------------------
| Base de connaissances — consultation ouverte, gestion administrateur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('base-connaissance')
    ->name('base-connaissance.')
    ->group(function () {
        Route::get('/', [BaseDeConnaissanceController::class, 'index'])->name('index');

        Route::middleware('role:Administrateur')->group(function () {
            Route::get('/creer', [BaseDeConnaissanceController::class, 'create'])->name('create');
            Route::post('/', [BaseDeConnaissanceController::class, 'store'])->name('store');
            Route::get('/{article}/modifier', [BaseDeConnaissanceController::class, 'edit'])->where('article', '[0-9]+')->name('edit');
            Route::put('/{article}', [BaseDeConnaissanceController::class, 'update'])->where('article', '[0-9]+')->name('update');
            Route::delete('/{article}', [BaseDeConnaissanceController::class, 'destroy'])->where('article', '[0-9]+')->name('destroy');
        });

        Route::get('/{article}', [BaseDeConnaissanceController::class, 'show'])->where('article', '[0-9]+')->name('show');
    });

require __DIR__.'/auth.php';
