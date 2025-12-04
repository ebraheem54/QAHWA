<?php

use App\Http\Controllers\Api\V1\interactions\ReactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('/reactions')->group(function () {
        Route::post('/posts/{post}', [ReactionController::class, 'reactionPost']);
        Route::post('/comments/{commentId}', [ReactionController::class, 'reactionComment']);
        Route::get('/posts/{post}/summary', [ReactionController::class, 'getSummary']);

    });
});
Route::get('/reactions/post-show/{post}', [ReactionController::class, 'showPostReaction']);
Route::get('/reactions/comment-show/{commentId}', [ReactionController::class, 'showCommentReaction']);
