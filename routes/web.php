<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'prosesLogin'])->name('login.proses');
Route::get('/home', [PageController::class, 'home'])->name('home');
Route::get('/masuk', [PageController::class, 'masuk'])->name('masuk');
Route::get('/signup', [PageController::class, 'signup'])->name('signup');
Route::get('/logout', [PageController::class, 'logout'])->name('logout');