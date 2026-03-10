<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebtController;

Route::get('/', [DebtController::class,'index'])->name('welcome');
Route::get('/create', [DebtController::class,'create'])->name('create');
Route::get('/edit/{id}', [DebtController::class,'edit'])->name('edit');
Route::post('/store', [DebtController::class,'store'])->name('store');
Route::put('/update/{id}', [DebtController::class,'update'])->name('update');
Route::delete('/delete/{id}', [DebtController::class,'delete'])->name('delete');
