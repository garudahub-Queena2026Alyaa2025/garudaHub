<?php

// Nama: Queena Kayra Andhara
// NIM: 252410102026

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RatingController;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');


Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('projects.index');
    });

    Route::resource('projects', ProjectController::class);
    Route::resource('bids', BidController::class);

    Route::post('/projects/{project}/rating', [RatingController::class, 'store'])
        ->name('ratings.store');
});
