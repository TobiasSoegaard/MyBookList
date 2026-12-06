<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index']);

Route::get('/create', [BookController::class, 'create']);

Route::get('/read/{id}', [BookController::class, 'read'])
    ->name('books.show');

Route::get('/update', [BookController::class, 'update']);