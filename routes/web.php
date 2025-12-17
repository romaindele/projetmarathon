<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'welcome'])->name('accueil');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/test-vite', fn() => view('test-vite'))->name('test-vite');


Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');
// Pages par caractéristique
Route::get('/rythmes/{rythme}/articles', [ArticleController::class, 'byRythme'])->name('articles.byRythme');
Route::get('/accessibilites/{accessibilite}/articles', [ArticleController::class, 'byAccessibilite'])->name('articles.byAccessibilite');
Route::get('/conclusions/{conclusion}/articles', [ArticleController::class, 'byConclusion'])->name('articles.byConclusion');

// Utilisateurs
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
Route::post('/users/{user}/follow', [FollowController::class, 'store'])->middleware('auth')->name('users.follow');

// Profil personnel
// Home (avec auth)
Route::post('/users/{user}/suivre', [SuiviController::class, 'store'])
    ->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
    ->name('articles.edit');

Route::put('/articles/{article}', [ArticleController::class, 'update'])
    ->name('articles.update');
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
    ->name('articles.destroy')
    ->middleware('auth');


Route::post('/users/{user}/suivre', [SuiviController::class, 'store'])
    ->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Profil
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
Route::match(['post', 'put'], '/profile/edit', [UserController::class, 'updateProfile'])->name('profile.update');

// Users
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Bouton follow (POST)
Route::post('/users/{user}/follow', [FollowController::class, 'store'])
    ->middleware('auth')
    ->name('users.follow');

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])
    ->middleware('auth')
    ->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])
    ->middleware('auth')
    ->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::post('/articles/{article}/like', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('articles.like');

Route::post('/articles/{article}/comment', [App\Http\Controllers\ArticleController::class, 'comment'])
    ->middleware('auth')
    ->name('articles.comment');
