<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

// Page home
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Profil utilisateur
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Suivi / follow
Route::post('/users/{user}/follow', [FollowController::class, 'store'])
    ->middleware('auth')
    ->name('users.follow');

// Profil personnel et édition
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
Route::match(['post', 'put'], '/profile/edit', [UserController::class, 'updateProfile'])->name('profile.update');

// ----------------------------------------
// Routes Articles
// Important : ordre correct pour éviter 404
// ----------------------------------------

// Liste des articles
Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

// Formulaire création article
Route::get('/articles/create', [ArticleController::class, 'create'])
    ->middleware('auth')
    ->name('articles.create');

// Stockage nouvel article
Route::post('/articles', [ArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.store');

// Détail article (DOIT être à la fin)
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');
