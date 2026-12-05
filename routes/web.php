<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index']);

Route::get('/create', [BookController::class, 'create']);

Route::get('/read', [BookController::class, 'read']);

Route::get('/update', [BookController::class, 'update']);