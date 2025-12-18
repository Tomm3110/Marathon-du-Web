<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AvisController;


Route::get('/', [ArticleController::class, 'home'])->name('homepage');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/home', function () {
    return redirect('/');
})->name("home");

Route::resource('article', ArticleController::class)->except(['index', 'destroy']);

Route::patch('/article/{article}/activer', [ArticleController::class, 'activer'])
    ->middleware("auth")
    ->name('article.activer');

Route::get('/profil/{user}', [UserController::class, 'show'])->name('user.show');
Route::post('/profil/{user}/follow', [UserController::class, 'toggleFollow'])
    ->middleware('auth')
    ->name('user.follow');

Route::middleware('auth')->group(function () {
    Route::get('profil/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('profil/{user}', [UserController::class, 'update'])->name('user.update');
});

Route::get('/mon-compte', [UserController::class, 'dashboard'])
    ->middleware('auth')
    ->name('user.dashboard');

Route::get('/profil', function() {
    return redirect()->route('user.dashboard');
})->middleware('auth');


Route::post('/article/{article}/avis', [AvisController::class, 'store'])
->name('avis.store');

Route::post('/articles/{article}/like', [ArticleController::class, 'toggleLike'])
    ->name('article.like')
    ->middleware('auth');

Route::get('/article/{article}/export', [ArticleController::class, 'exportMarkdown'])->name('article.export');

Route::get('/auteurs', [UserController::class, 'auteurs'])->name('auteurs');
