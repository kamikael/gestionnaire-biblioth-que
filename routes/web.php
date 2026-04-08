<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntsController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index']);
Route::get('/accueil', [AccueilController::class, 'index'])->name('accueil');
Route::resource('livres', LivreController::class);
Route::resource('auteurs', AuteurController::class)->only(['index', 'create', 'store']);
Route::resource('categories', CategorieController::class)->only(['index', 'create', 'store']);
Route::get('/emprunts', [EmpruntsController::class, 'index'])->name('emprunts.index');
