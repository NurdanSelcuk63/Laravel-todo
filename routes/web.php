<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 1. DÜZELTME: /categories yolunu Controller'daki index metoduna bağlayın.
// index metodu veriyi (categories) çekip view'e gönderecektir.
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// 2. DÜZELTME: /categories/create yolunu Controller'daki create metoduna bağlayın.
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');

Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
// NOT: Laravel'de genellikle Resource Controller kullanmak daha temizdir:
// Route::resource('categories', CategoryController::class);


Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');