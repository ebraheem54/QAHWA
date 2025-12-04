<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Services\ApiResponseService;
use App\Services\HomepageService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    //
    protected homepageService $homepageService;
    protected ApiResponseService $apiResponse;

    public function __construct(homepageService $homepageService, ApiResponseService $apiResponse)
    {
        $this->homepageService = $homepageService;
        $this->apiResponse = $apiResponse;
    }
  public function getVideo()
{
    return $this->handleRequest(function () {
        $videos = $this->homepageService->getVideos();

         if ($videos->total() === 0) {
            return $this->apiResponse->success([], 'No videos available', 200);
        }

        $transformedVideos = $videos->through(function ($video) {
            return new \App\Http\Resources\PostResource($video);
        });

        return response()->json($transformedVideos);
    });
}


   public function getPodcast()
    {
      return $this->handleRequest(function () {
             $podcasts = $this->homepageService->getPodcasts();

              if ($podcasts->total() === 0) {
              return $this->apiResponse->success([], 'No podcasts available', 200);
           }
             $transformedPodcasts = $podcasts->through(function ($podcast) {
             return new \App\Http\Resources\PostResource($podcast);
             });

             return response()->json($transformedPodcasts);
        });
    }


    public function getLivestream()
    {
        return $this->handleRequest(function (){
            $livestreams=$this->homepageService->getLivestreams();
            return response()->json($livestreams);
        });
    }

    public function videoSuggestion(string $post_id)
    {
        return $this->handleRequest(function()use($post_id){
            $videos=$this->homepageService->videoSuggestions($post_id);
            return response()->json($videos);
        });
    }

    protected function handleRequest(callable $callback)
    {
        try {
            return $callback();
        } catch (Exception $e) {
            // You can also log the exception here if needed
            return $this->apiResponse->error();
        }
    }
}