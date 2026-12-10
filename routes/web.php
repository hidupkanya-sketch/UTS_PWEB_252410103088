<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'showLogin'])->name('login');
Route::post('/login', [PageController::class, 'handleLogin'])->name('login.submit');
Route::get('/dashboard/{username?}', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/pengelolaan/{username?}', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile/{username?}', [PageController::class, 'profile'])->name('profile');
