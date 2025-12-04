<?php
namespace App\Services;

use App\Http\Resources\PostResource;
use App\Models\Podcast;

class PodcastService {

    protected $storageService,$postService;
    protected $apiResponseService;

    public function __construct(StorageService $storageService , PostService $postService,ApiResponseService $apiResponseService)
    {
        $this->storageService = $storageService;
        $this->postService = $postService;
        $this->apiResponseService = $apiResponseService;

    }

    public function index()
    {
        return $this->postService->podcastIndex();
    }

    public function uploadPodcast(array $data )
    {
        $user = auth()->user();

        $podcast = $data['audio'] ;
        $imagePodcast = $data['image_url'] ?? null ;

        $PathImagePodcast = null;
        if($imagePodcast != null){
          $PathImagePodcast = $this->storageService->storeUserImage($imagePodcast,$user->id,'podcastimage');
        }


        $podcastPath = $this->storageService->storeMedia(   $podcast ,'podcats',$user->id);
         $post =  $this->postService->createPost($user,'podcast',$data['description']??null, $data['title'], $data['category_ids']);

        Podcast::create([
            'post_id' => $post->id,
            'description' => $data['description']??null,
            'audio_url' => $podcastPath,
            'image_url' => $PathImagePodcast ??null
        ]);

        return new PostResource($post);
    }


    public function deletePodcast(Podcast $podcast)
    {
        $this->storageService->delete($podcast->audio_url);

        if ($podcast->image_url) {
            $this->storageService->delete($podcast->image_url);
        }

        if ($podcast->post->delete()) {
            return $this->apiResponseService::success(null, "Podcast Deleted successfully", 200);
        } else {
            return $this->apiResponseService::error(null, "Faild to Delete podcast", 400);
        }
    }




}