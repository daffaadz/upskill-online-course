<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', function () {
    return 'Halaman courses (belum dibuat)';
})->name('courses');

Route::get('/course/{id}', function ($id) {
    return 'Halaman courses (belum dibuat)';
})->name('course.show');

Route::get('/login', function () {
    return 'Halaman courses (belum dibuat)';
})->name('login');

Route::get('/register', function () {
    return 'Halaman courses (belum dibuat)';
})->name('register');
