<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;


/*
|--------------------------------------------------------------------------
| Portfolio Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PortfolioController::class, 'home'])
    ->name('home');

Route::get('/about', [PortfolioController::class, 'about'])
    ->name('about');

Route::get('/skills', [PortfolioController::class, 'skills'])
    ->name('skills');

Route::get('/experience', [PortfolioController::class, 'experience'])
    ->name('experience');

Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('projects');

Route::get('/contact', [PortfolioController::class, 'contact'])
    ->name('contact');

/*
|--------------------------------------------------------------------------
| Dashboard Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])
  ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';