<?php

use App\Http\Controllers\Api\V1\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// oauth
Route::get('/login/google/redirect', [GoogleAuthController::class, 'redirectToGoogle']);
Route::get('/login/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);
