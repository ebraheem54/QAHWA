<?php

use App\Http\Controllers\Api\V1\interactions\CommentController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('/comments')->group(function(){

        Route::post('{postId}', [CommentController::class, 'createComment']);

        Route::put('{comment}', [CommentController::class, 'editComment']);

        Route::delete('{comment}', [CommentController::class, 'removeComment']);

    });

});
Route::get('/comments/{post}', [CommentController::class, 'showAllCommentsOnThisPost']);
