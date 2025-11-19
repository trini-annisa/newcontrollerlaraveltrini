<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route menggunakan Controller
Route::get('/', [PageController::class, 'index'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/education', [PageController::class, 'education'])->name('education');

Route::get('/experience', [PageController::class, 'experience'])->name('experience');

Route::get('/licenses', [PageController::class, 'licenses'])->name('licenses');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Route untuk handle form contact (POST)
Route::post('/contact', [PageController::class, 'contactSend'])->name('contact.submit');