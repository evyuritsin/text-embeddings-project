<?php

use App\Http\Controllers\TextController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home - List all texts
Route::get('/', [TextController::class, 'index'])->name('texts.index');

// Create text
Route::get('/texts/create', [TextController::class, 'create'])->name('texts.create');
Route::post('/texts', [TextController::class, 'store'])->name('texts.store');

// Edit text
Route::get('/texts/{id}/edit', [TextController::class, 'edit'])->name('texts.edit');
Route::put('/texts/{id}', [TextController::class, 'update'])->name('texts.update');
Route::patch('/texts/{id}', [TextController::class, 'update']);

// Delete text
Route::delete('/texts/{id}', [TextController::class, 'destroy'])->name('texts.destroy');
