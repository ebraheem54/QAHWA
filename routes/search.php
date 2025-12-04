<?php



use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){

    Route::prefix('/search')->group(function(){
    
       Route::get('/users',[SearchController::class,'searchUser']);

       Route::get('/post',[SearchController::class,'searchPost']);

       Route::get('/videos',[SearchController::class,'searchVideo']);

       Route::get('/podcasts',[SearchController::class,'searchPodcast']);

       Route::get('/livestreams',[SearchController::class,'searchLivestream']);

       Route::get('/list',[SearchController::class,'showSearchList']);

       Route::get('/delete/{searchId}',[SearchController::class,'searchDelete']);
    });
    
});