<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FuzzyController;

Route::get('/', [FuzzyController::class, 'index'])->name('fuzzy.index');
Route::post('/store', [FuzzyController::class, 'store'])->name('fuzzy.store');
Route::get('/hitung-fuzzy', [FuzzyController::class, 'hitungFuzzy'])->name('hitung.fuzzy');
Route::delete('/hapus/{id}', [FuzzyController::class, 'destroy'])->name('fuzzy.destroy');
