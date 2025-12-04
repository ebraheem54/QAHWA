<?php

use App\Http\Controllers\Api\V1\User\FollowController;
use Illuminate\Support\Facades\Route;



Route::middleware('auth:sanctum')->prefix('follows')->group(function () {
    
    Route::post('{account_id}', [FollowController::class, 'handleFollow']); 
    Route::get('followers/{account_id?}', [FollowController::class, 'getFollowers']); 
    Route::get('following/{account_id?}', [FollowController::class, 'getFollowing']); 
    Route::delete('followers/{account_id}', [FollowController::class, 'removeFollower']); 
    Route::get('mutual/{account_id}', [FollowController::class, 'isMutualFollow']); 
    Route::get('mutuals', [FollowController::class, 'getMutualFollows']); 
    Route::get('/check-follow/{account_id}',[FollowController::class,'checkFollow']);

});
