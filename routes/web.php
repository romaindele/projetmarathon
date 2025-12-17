<?php
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', [HomeController::class, 'welcome'])->name('accueil');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::post('/users/{user}/suivre', [SuiviController::class, 'store'])
    ->middleware('auth');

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
Route::get('/profile', [UserController::class, 'profile'])->name('profile');

// Page édition du profil
Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
Route::match(['post','put'],'/profile/edit', [UserController::class, 'updateProfile'])->name('profile.update');
Route::post('/profile/edit', [UserController::class, 'updateProfile'])->name('profile.update');
Route::put('/profile/edit', [UserController::class, 'updateProfile'])->name('profile.update');

// Page profil d'un utilisateur
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Bouton follow (POST)
Route::post('/users/{user}/follow', [FollowController::class, 'store'])
    ->middleware('auth')
    ->name('users.follow');

Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::post('/articles/{article}/like', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('articles.like');