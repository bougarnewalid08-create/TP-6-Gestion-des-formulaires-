<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/etudiant/create', [EtudiantController::class, 'create'])->name('etudiant.create');
Route::post('/etudiant/store', [EtudiantController::class, 'store'])->name('etudiant.store');

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
