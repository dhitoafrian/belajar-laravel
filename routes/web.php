<?php

use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/', function () {
    return view('welcome');
});

Route::get('/profile', [ProfileController::class, 'index'])->name("profil");

Route::get('/biodata', [BiodataController::class, 'index'])->name("portofolio");
