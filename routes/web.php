<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ImageLoginController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\CalculatorController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home'));
Route::get('/calculator', fn () => view('calculator'))
    ->middleware('auth');

Route::get('/about', fn () => view('about'));

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// Register
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// Login
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Image Based Direct Login (FINAL FIX)
|--------------------------------------------------------------------------
*/

// GET fallback (prevents 404 if browser sends GET)
Route::get('/image-login', function () {
    return redirect('/');
});

// POST actual login
Route::post('/image-login', [ImageLoginController::class, 'login'])
    ->name('image.login');

/*
|--------------------------------------------------------------------------
| Library (Only Logged-in User)
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Library (Only Logged-in User)
|--------------------------------------------------------------------------
*/

Route::get('/library-form', [LibraryController::class, 'showForm'])
    ->middleware('auth');

Route::post('/library-form', [LibraryController::class, 'store'])
    ->middleware('auth');

Route::get('/my-books', [LibraryController::class, 'myBooks'])
    ->middleware('auth');

Route::get('/my-books/{id}/edit', [LibraryController::class, 'edit'])
    ->middleware('auth')
    ->name('my-books.edit');

Route::post('/my-books/{id}/update', [LibraryController::class, 'update'])
    ->middleware('auth')
    ->name('my-books.update');

Route::delete('/my-books/{id}', [LibraryController::class, 'destroy'])
    ->middleware('auth')
    ->name('my-books.delete');

    Route::get('/calculator', [CalculatorController::class, 'show'])
    ->middleware('auth');

Route::post('/calculator', [CalculatorController::class, 'calculate'])
    ->middleware('auth');

Route::put('/my-books/{id}/update', [LibraryController::class, 'update'])
    ->name('my-books.update');

