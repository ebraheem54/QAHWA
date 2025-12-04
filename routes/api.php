<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\EmailVerificationController;
use App\Http\Controllers\Api\V1\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\Category\CategoryController;
use App\Http\Controllers\Api\V1\Chat\CallController;
use App\Http\Controllers\Api\V1\Chat\ChatController;
use App\Http\Controllers\Api\V1\Chat\ChatRequestController;
use App\Http\Controllers\Api\V1\Chat\MessageController;
use App\Http\Controllers\Api\V1\Posts\PodcastController;
use App\Http\Controllers\Api\V1\Posts\VideoController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Http\Middleware\EnsurePasswordResetAllowed;
use App\Services\GoogleMeetService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Http\Request;

require __DIR__ . '/postPlay.php';
require __DIR__ . '/follow.php';
require __DIR__ . '/comment.php';
require __DIR__ . '/reactions.php';
require __DIR__ . '/search.php';
require __DIR__ .'/homepage.php';

Route::post('/broadcasting/auth', function (Request $request) {
    return Broadcast::auth($request);
})->middleware('auth:sanctum');





Route::post('/broadcasting/auth', function (Request $request) {
    return Broadcast::auth($request);
})->middleware('auth:sanctum');


// Auth routes
Route::post('register', [AuthController::class, 'register']); // register and send OTP internally
Route::post('/login', [AuthController::class, 'login']);

// reset password
Route::prefix('password-reset')->group(function () {
    Route::post('request', [ResetPasswordController::class, 'requestOtp'])->middleware('throttle:4,1');
    Route::post('verify-otp', [ResetPasswordController::class, 'verifyOtp'])->middleware('throttle:5,1');
    Route::post('resend-otp', [ResetPasswordController::class, 'resendOtp']);
    Route::post('set-new-password', [ResetPasswordController::class, 'resetPassword'])
        ->middleware('throttle:3,1', EnsurePasswordResetAllowed::class);
});


// Endpoint for verifying the OTP code sent to user's email
Route::post('email/verification', [EmailVerificationController::class, 'verifyOtp']);
Route::post('email/verification/resend', [EmailVerificationController::class, 'resend']);


// Public video routes

Route::get('/videos', [VideoController::class, 'index']);



// Public podcast routes
Route::get('/podcasts', [PodcastController::class, 'index']);



Route::middleware('auth:sanctum')->group(function () {


    Route::post('/meet', function (GoogleMeetService $service) {
    $link = $service->createMeet('Chat Room Call');
    return response()->json(['link' => $link]);
});


    Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/call-notify', [CallController::class, 'notify']);

 
    Route::prefix('requests')->group(function () {
        Route::post('/', [ChatRequestController::class, 'store']);  
        Route::get('/', [ChatRequestController::class, 'index']);  
        Route::patch('{chatRequest}/accept', [ChatRequestController::class, 'accept']);
        Route::patch('{chatRequest}/reject', [ChatRequestController::class, 'reject']);
    });
    

    Route::prefix('chats')->group(function () {
        Route::post('create-group', [ChatController::class, 'startGroup']);
        Route::get('/', [ChatController::class, 'index']);
        Route::get('/{chat}', [ChatController::class, 'show']);
        Route::post('{chat}/members', [ChatController::class, 'addParticipants']);
        Route::delete('{chat}/members/{user}', [ChatController::class, 'removeParticipants']);
        Route::delete('{chat}/leave', [ChatController::class, 'leaveChat']);
        Route::patch('{chat}/members/{user}', [ChatController::class, 'promoteToAdmin']);
        //messages 
        Route::post('{chat}/messages', [MessageController::class, 'store']);
        Route::post('{chat}/messages/{message}', [MessageController::class, 'update']);
        Route::delete('{chat}/messages/{message}', [MessageController::class, 'delete']);
        Route::delete('{chat}/messages/{message}/from-all', [MessageController::class, 'deleteFromAllUser']);
        Route::post('chats/{chat}/seen', [MessageController::class, 'markAsSeen']);
        Route::post('/private', [ChatController::class, 'startPrivate']);
        
    });

    // User profile
    Route::prefix('users')->group(function () {
        Route::get('profile', [UserController::class, 'show']);
        Route::post('profile', [UserController::class, 'update']);
        Route::delete('profile', [UserController::class, 'destroy']);
    });

    // Video uploads
    Route::prefix('videos')->group(function () {
        Route::post('upload', [VideoController::class, 'upload']);
        Route::delete('{video}', [VideoController::class, 'destroy']);
        Route::get('/{video}', [VideoController::class, 'show']);
    });

    // Podcast uploads
    Route::prefix('podcasts')->group(function () {
        Route::post('upload', [PodcastController::class, 'upload']);
        Route::get('/{podcast}', [PodcastController::class, 'show']);
        Route::delete('{podcast}', [PodcastController::class, 'destroy']);
    });


    Route::post('/generate-presigned-url', [VideoController::class, 'generatePresignedUrl']);
    Route::post('/store-uploaded-video', [VideoController::class, 'storeUploadedVideo']);

    //categories
    Route::get('/categories', [CategoryController::class, 'index']);

});



// Public user routes
Route::get('/users/{user}', [UserController::class, 'showWithoutAuth']);
Route::get('/users/{user}/uploads', [UserController::class, 'uploads']);