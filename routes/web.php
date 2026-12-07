<?php

// Nama: Alyaa Mutiara Lathifa
// NIM: 252410102025

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AuthController;


Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');


// Dibatasi 5 percobaan per menit untuk mencegah brute force
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('projects.index');
    });

    Route::resource('projects', ProjectController::class);
    Route::resource('bids', BidController::class);
});