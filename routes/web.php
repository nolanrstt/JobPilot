<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\CandidatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🌍 Page d’accueil publique
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ------------------- OFFRES -------------------
Route::get('/offres', [OffreController::class, 'index'])->name('offres.index');
Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/offres.create', [OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres.edit'); // 🆕
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update'); // 🆕
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres.destroy');
    Route::post('/offres/{offre}/postuler', [OffreController::class, 'postuler'])->name('offres.postuler');
});

// ------------------- ENTREPRISES -------------------
Route::get('/entreprises', [EntrepriseController::class, 'index'])->name('entreprises.index');
Route::get('/entreprises/{entreprise}', [EntrepriseController::class, 'show'])->name('entreprises.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/entreprises.create', [EntrepriseController::class, 'create'])->name('entreprises.create');
    Route::post('/entreprises', [EntrepriseController::class, 'store'])->name('entreprises.store');
    Route::get('/entreprises/{entreprise}/edit', [EntrepriseController::class, 'edit'])->name('entreprises.edit');
    Route::put('/entreprises/{entreprise}', [EntrepriseController::class, 'update'])->name('entreprises.update');
    Route::delete('/entreprises/{entreprise}', [EntrepriseController::class, 'destroy'])->name('entreprises.destroy');
});

// ------------------- CANDIDATS -------------------
Route::get('/candidats', [CandidatController::class, 'index'])->name('candidats.index');
Route::get('/candidats/{candidat}', [CandidatController::class, 'show'])->name('candidats.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/candidats.create', [CandidatController::class, 'create'])->name('candidats.create');
    Route::post('/candidats', [CandidatController::class, 'store'])->name('candidats.store');
    Route::get('/candidats/{candidat}/edit', [CandidatController::class, 'edit'])->name('candidats.edit');
    Route::put('/candidats/{candidat}', [CandidatController::class, 'update'])->name('candidats.update');
    Route::delete('/candidats/{candidat}', [CandidatController::class, 'destroy'])->name('candidats.destroy');
});

// ------------------- DASHBOARD (Breeze) -------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
