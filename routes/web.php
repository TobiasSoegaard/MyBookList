<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

//public routes
Route::get('/', [BookController::class, 'index']);

Route::get('/read/{id}', [BookController::class, 'read'])
    ->name('books.show');

Route::get('/update', [BookController::class, 'update']);

    //delete book
Route::delete('/books/{id}', [BookController::class, 'destroy'])
    ->name('books.destroy');

    //User Registration form
Route::get('/register', [RegisterController::class, 'ShowRegistrationForm'])
    ->name('register');

    // Process the registration form submission
Route::post('/register', [RegisterController::class, 'Register'])
    ->name('register.submit');
    
    //login
    Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

    Route::get('/books/list', [BookController::class, 'list']);

    Route::get('/books/data', [BookController::class, 'getBooks']);


//Authenticated routes

    //logout
    Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/books/create', [BookController::class, 'create'])
            ->name('books.create');
        Route::post('/books', [BookController::class, 'store'])
            ->name('books.store');
    });