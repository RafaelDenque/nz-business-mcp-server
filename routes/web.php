<?php

use App\Http\Controllers\GitHubController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('/login', 'auth.login')->middleware('guest')->name('login');
Route::get('/login/github', [GitHubController::class, 'redirect'])->middleware('guest')->name('login.github');
Route::get('/login/github/callback', [GitHubController::class, 'callback'])->name('login.github.callback');
