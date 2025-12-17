<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'welcome'])->name('accueil');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::post('/users/{user}/suivre', [SuiviController::class, 'store'])
    ->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');
Route::post('/users/{user}/suivre', [SuiviController::class, 'store'])
    ->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Page profil d'un utilisateur
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Bouton follow (POST)
Route::post('/users/{user}/follow', [FollowController::class, 'store'])
    ->middleware('auth')
    ->name('users.follow');


// Page profil personnel
Route::get('/profile', [UserController::class, 'profile'])->name('profile');

// Page édition du profil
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

// Page profil d'un utilisateur
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Bouton follow (POST)
Route::post('/users/{user}/follow', [FollowController::class, 'store'])
    ->middleware('auth')
    ->name('users.follow');
// Stockage nouvel article
Route::post('/articles', [ArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.store');

// Détail article (DOIT être à la fin)
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::post('/articles/{article}/like', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('articles.like');