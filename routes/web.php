<?php

use App\Http\Controllers\LibraryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/users' , [UserController::class,'getUserNames']);
// Route::get('/check-user' , [UserController::class,'checkIfUserExists']);




Route::get('/inventory', [LibraryController::class, 'getInventory']);

Route::get('/searchbooks', [LibraryController::class, 'searchBookByAuthor']);

Route::get('/books/analyze', [LibraryController::class, 'analyzeInventory']);