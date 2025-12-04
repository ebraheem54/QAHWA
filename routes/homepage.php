<?php

use App\Http\Controllers\Api\V1\HomepageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Http\Request;

Route::middleware('auth:sanctum')->group(function ()
{

    Route::prefix('/homepage')->group(function(){

        Route::get('/video',[HomepageController::class,'getVideo']);

        Route::get('/podcast',[HomepageController::class,'getPodcast']);

        Route::get('/livestream',[HomepageController::class,'getLivestream']);
    });
    Route::get('/videoSugg/{postId}',[HomepageController::class,'videoSuggestion']);
    
});

