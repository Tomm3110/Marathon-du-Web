<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;


Route::get('/', [ArticleController::class, 'home'])->name('homepage');

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/article/create', [ArticleController::class, 'create'])->name("article.create");
Route::post('/article', [ArticleController::class, 'store'])->name("article.store");
Route::get('/article/{article}', [ArticleController::class, 'show'])->name("article.show");

Route::get('/profil/{user}', [UserController::class, 'show'])->name('user.show');
Route::post('/profil/{user}/follow', [UserController::class, 'toggleFollow'])
    ->middleware('auth')
    ->name('user.follow');

Route::get('/mon-compte', [UserController::class, 'dashboard'])
    ->middleware('auth')
    ->name('user.dashboard');

Route::post('/articles/{article}/like', [ArticleController::class, 'toggleLike'])
    ->name('article.like')
    ->middleware('auth');
