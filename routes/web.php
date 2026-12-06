<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index']);

Route::get('/read/{id}', [BookController::class, 'read'])
    ->name('books.show');

Route::get('/update', [BookController::class, 'update']);

// Display the creation form
Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

// Process the submitted form
Route::post('/books', [BookController::class, 'store'])
    ->name('books.store');

    //delete book
Route::delete('/books/{id}', [BookController::class, 'destroy'])
    ->name('books.destroy');