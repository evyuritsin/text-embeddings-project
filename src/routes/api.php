<?php

use App\Http\Controllers\TextController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', [TextController::class, 'health']);

// CRUD operations
Route::get('/texts', [TextController::class, 'apiIndex']);
Route::get('/texts/{id}', [TextController::class, 'apiShow']);
Route::post('/texts', [TextController::class, 'apiStore']);
Route::put('/texts/{id}', [TextController::class, 'apiUpdate']);
Route::delete('/texts/{id}', [TextController::class, 'apiDestroy']);