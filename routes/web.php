<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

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

