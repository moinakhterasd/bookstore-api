<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Authentication
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Books Public Endpoints
Route::get('books', [BookController::class, 'list']);
Route::get('books/{id}', [BookController::class, 'show']);
Route::get('search-book/{title}', [BookController::class, 'searchBook']);

// Book Write Operations
Route::post('books', [BookController::class, 'addBook']);
Route::put('books/{id}', [BookController::class, 'updateBook']);
Route::delete('books/{id}', [BookController::class, 'deleteBook']);

// Authenticated Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('profile', [AuthController::class, 'profile']);

    // User Management
    Route::apiResource('users', UserController::class);
});
