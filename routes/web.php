<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\EmpruntController;
use App\Models\Livre;

/*
|--------------------------------------------------------------------------
| Page d'accueil
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (bibliothèque)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $livres = Livre::all();
    return view('dashboard', compact('livres'));
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Routes LIVRES (ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/livres/create', [LivreController::class, 'create']);
    Route::post('/livres', [LivreController::class, 'store']);

    Route::get('/livres/{id}/edit', [LivreController::class, 'edit']);
    Route::put('/livres/{id}', [LivreController::class, 'update']);

    Route::delete('/livres/{id}', [LivreController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Routes LIVRES (UTILISATEUR CONNECTÉ)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/livres', [LivreController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | EMPRUNTS
    |--------------------------------------------------------------------------
    */
    Route::get('/emprunts', [EmpruntController::class, 'index']);
    Route::get('/emprunts/create', [EmpruntController::class, 'create']);
    Route::post('/emprunts', [EmpruntController::class, 'store']);
    Route::get('/emprunts/{id}/retour', [EmpruntController::class, 'retour']);
});

/*
|--------------------------------------------------------------------------
| PROFILE (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';