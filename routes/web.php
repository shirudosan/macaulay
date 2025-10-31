<?php

use App\Http\Controllers\BondController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BondController::class, 'index'])->name('home');
Route::post('/calculate', [BondController::class, 'calculate'])->name('calculate');
Route::post('/upload', [BondController::class, 'upload'])->name('upload');

