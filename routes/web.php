<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Route::get('/tentang', function () {
//     return '<h1>Ini adalah Halaman Tentang Aplikasi Event Hub</h1>';
//     });

// Route::get('/kontak', function () {
//     return view('contact');
//     });

// Route::get('/profile', function () {
//     return view('profile');
//     });

// Route::get('/katalog', function () {
//     return view('katalog');
//     });

// Route::get('/bantuan', function () {
//     return view('bantuan');
//     });

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);
Route::get('/event', [EventController::class, 'showEvent']);
