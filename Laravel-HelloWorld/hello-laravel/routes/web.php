<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

// 1. Route yang langsung mengembalikan teks (tanpa view)
Route::get('/hello-text', fn () => 'Hello World dari Laravel!');

// 2. Route yang langsung menampilkan view
Route::view('/', 'welcome', ['versi' => app()->version()])->name('home');

// 3. Route ke controller -> view (pola MVC)
Route::get('/hello', [HelloController::class, 'index'])->name('hello');

// 4. Route dengan parameter
Route::get('/hello/{nama}', [HelloController::class, 'sapa'])
    ->where('nama', '[A-Za-z\-]+')
    ->name('hello.sapa');
