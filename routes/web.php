<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController; // tambahkan ini

// Halaman beranda
Route::get('/', function () {
    return view('home');
});

// Halaman about
Route::get('/about', function () {
    return view('about');
});

// Halaman blog (ambil data dari database melalui controller)
Route::get('/blog', [PostController::class, 'index']);

// Halaman contact
Route::get('/contact', function () {
    return view('contact');
});


