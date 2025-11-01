<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmesController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieActionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\profile\ProfileController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\GameActionController;

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
| Acessíveis sem login
*/
Route::get('/', [FilmesController::class, 'index'])
    ->middleware('guest')
    ->name('home.index');

Route::get('/filme/{id}', [FilmesController::class, 'show'])->name('filmes.show');

// Rotas de Games (públicas)
Route::get('/games', [GamesController::class, 'index'])->name('games.index');
Route::get('/games/{id}', [GamesController::class, 'show'])->name('games.show');
Route::get('/games/search', [GamesController::class, 'search'])->name('games.search');

// Ações de Games (protegidas por auth)
Route::middleware('auth')->group(function () {
    // ... outras rotas auth ...

    // Ações para games
    Route::post('/games/{id}/like', [GameActionController::class, 'toggleLike'])->name('games.like');
    Route::post('/games/{id}/watchlist', [GameActionController::class, 'toggleWatchlist'])->name('games.watchlist');
    Route::post('/games/{id}/review', [GameActionController::class, 'review'])->name('games.review');
});

// Rota de busca global
Route::get('/search', [SearchController::class, 'search'])->name('search');

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
| Registro, login e logout
*/
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Área do Usuário
|--------------------------------------------------------------------------
| Apenas usuários logados podem acessar
*/
Route::middleware('auth')->group(function () {

    // Dashboard/Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Rotas de perfil
    Route::get('/profile/{user:arroba}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/{user:arroba}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/{user:arroba}', [ProfileController::class, 'update'])->name('profile.update');

    // Ações relacionadas a filmes
    Route::prefix('filme/{tmdbId}')->group(function () {
        Route::post('/like', [MovieActionController::class, 'toggleLike'])->name('filme.like.toggle');
        Route::post('/review', [MovieActionController::class, 'review'])->name('filme.review.add');
        Route::post('/watchlist', [MovieActionController::class, 'toggleWatchlist'])->name('filme.watchlist.toggle');
    });

    // Ações relacionadas a games 
    Route::prefix('game/{id}')->group(function () {
        Route::post('/like', [GameActionController::class, 'toggleLike'])->name('game.like.toggle');
        Route::post('/review', [GameActionController::class, 'review'])->name('game.review.add');
        Route::post('/watchlist', [GameActionController::class, 'toggleWatchlist'])->name('game.watchlist.toggle');
    });
});

