<?php

namespace App\Http\Controllers\Api\V1\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Podcasts\DeletePodcastRequest;
use App\Http\Requests\Podcasts\StorePodcastRequest;
use App\Http\Resources\PostResource;
use App\Models\Podcast;
use App\Models\Post;
use App\Services\ApiResponseService;
use App\Services\PodcastService;
use App\Services\PostService;

use function Pest\Laravel\json;

class PodcastController extends Controller
{
    
    protected $podcastService;
    protected $apiResponseService;
 

    public function __construct(PodcastService $podcastService, ApiResponseService $apiResponseService)
    {
        $this->podcastService = $podcastService;
        $this->apiResponseService = $apiResponseService;
    }
    
    public function index()
    {
        return $this->podcastService->index();
    }

    public function upload(StorePodcastRequest $request )
    {    
        $validatedData = $request->validated();
        $podcast = $this->podcastService->uploadPodcast(  $validatedData);
        return $this->apiResponseService->success($podcast,'Podcast Created successfully',200);
    }


    public function  destroy(DeletePodcastRequest $request ,Podcast $podcast) {
     
          return  $this->podcastService->deletePodcast($podcast);
    }
    

    public function show(Podcast $podcast)
    {
         $postService = new PostService();
         return $this->apiResponseService::success($postService->play($podcast->post), "Podcast retrieved successfully", 200);
        
    }
    
}