<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\BiodataController;

// Routes untuk halaman public
Route::get('/', function () {
    return view('welcome');
});

Route::get('/biodata', [BiodataController::class, 'index'])->name("portofolio");

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', AdminPostController::class);
});
    