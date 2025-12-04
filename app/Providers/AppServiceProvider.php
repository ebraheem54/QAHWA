<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Broadcast::routes(['middleware' => ['auth:sanctum']]);      
        $this->bindMediaModel('video', 'video', \App\Models\Video::class);
        $this->bindMediaModel('podcast', 'podcast', \App\Models\Podcast::class);
        $this->bindMediaModel('livestream', 'livestream', \App\Models\Livestream::class);
    }


    private function bindMediaModel(string $param, string $type, string $modelClass)
    {
        Route::bind($param, function ($postId) use ($type, $modelClass) {
            return $modelClass::whereHas('post', function ($query) use ($postId, $type) {
                $query->where('id', $postId)->where('type', $type);
            })->with('post')->firstOrFail();
        });
    }

}