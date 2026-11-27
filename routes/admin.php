<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/genders', [SectionController::class, 'genders'])->name('genders.index');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{user}/restore', [UserController::class, 'restore'])->withTrashed()->name('users.restore');

        Route::get('/reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
        Route::get('/films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('films.reviews.index');
        Route::patch('/reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
        Route::delete('/reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
        Route::get('/films/{film}/ratings', [RatingFilmController::class, 'index'])->name('films.ratings.index');
        Route::delete('/ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});

Route::middleware('auth:admin')->group(function () {
    Route::resource('countries', CountryController::class)->except(['show'])->names('admin.countries');
    Route::resource('categories', CategoryController::class)->except(['show'])->names('admin.categories');
    Route::resource('films', FilmController::class)->except(['show'])->names('admin.films');
    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->names('admin.films.categories');
});