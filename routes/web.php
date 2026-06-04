<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/articles', [MainController::class, 'articles'])->name('articles.index');
Route::get('/articles/{slug}', [MainController::class, 'article'])->name('articles.show');
Route::get('/categories', [MainController::class, 'categories'])->name('categories.index');
Route::get('/about', [MainController::class, 'about'])->name('about');

Route::redirect('/dashboard-legacy', '/dashboard')->name('dashboard');

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/articles', [DashboardController::class, 'articles'])->name('articles');
    Route::get('/categories', [DashboardController::class, 'categories'])->name('categories');
    Route::get('/utilisateurs', [DashboardController::class, 'users'])->name('users');
    Route::get('/commentaires', [DashboardController::class, 'comments'])->name('comments');
    Route::get('/reglages', [DashboardController::class, 'settings'])->name('settings');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
