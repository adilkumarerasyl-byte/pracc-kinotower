<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Loaded by App\Providers\RouteServiceProvider with the "admin" middleware
| group and the "/admin" prefix.
|
*/

Route::name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'index'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::resource('countries', CountryController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('films', FilmController::class);
        Route::resource('films.categories', CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore.patch');

        Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
        Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved.patch');
        Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

        Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
        Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
    });
});
