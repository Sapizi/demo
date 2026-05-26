<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BooksController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [UserController::class, 'registerView'])->name('registerView');
Route::post('/register', [UserController::class, 'registerPost'])->name('registerPost');

Route::get('/login', [UserController::class, 'loginView'])->name('loginView');
Route::post('/login', [UserController::class, 'loginPost'])->name('loginPost');

Route::middleware('auth')->group(function(){
    Route::resource('books', BooksController::class);
});

