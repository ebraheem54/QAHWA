<?php

use App\Http\Controllers\Api\V1\User\PostPlayController;

use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){

    Route::prefix('/post-plays')->group(function(){

        Route::post('/{post}',[PostPlayController::class,'postPlay']);
        Route::get('/played',[PostPlayController::class,'getPlayedPosts']);
    });
    

});