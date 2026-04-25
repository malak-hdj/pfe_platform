<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActiviteController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/activities', [ActiviteController::class, 'index']);
Route::get('/activities/{id}', [ActiviteController::class, 'show']);