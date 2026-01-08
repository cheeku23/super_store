<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Store pages
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/products', [StoreController::class, 'products'])->name('products');
Route::get('/about', [StoreController::class, 'aboutPage'])->name('about');
Route::get('/contact', [StoreController::class, 'contactPage'])->name('contact.page');

// Contact form actions
Route::post('/contact', [StoreController::class, 'contact'])->name('contact.submit');
Route::patch('/contact', [StoreController::class, 'contactUpdate'])->name('contact.update');
