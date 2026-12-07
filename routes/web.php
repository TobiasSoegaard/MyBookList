<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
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

    //User Registration form
Route::get('/register', [RegisterController::class, 'ShowRegistrationForm'])
    ->name('register');

    // Process the registration form submission
Route::post('/register', [RegisterController::class, 'Register'])
    ->name('register.submit');

    //login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

    //logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');