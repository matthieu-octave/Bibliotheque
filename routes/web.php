<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;

// Route de Bienvenue

Route::get('/', function () { return view('welcome'); });

// Routes d'Authentification
Route::get('/inscription', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);
Route::get('/connexion', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// Routes Protégées
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/books/trash', [BookController::class, 'trash'])->name('books.trash');
    Route::patch('/books/{book}/restore', [BookController::class, 'restore'])->name('books.restore');
    Route::resource('authors', AuthorController::class);
    Route::resource('books', BookController::class);
});
