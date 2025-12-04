<?php

namespace App\Services;

use App\Http\Resources\PostResource;
use App\Jobs\ProcessVideoJob;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VideoService
{

    protected $postService;
    protected $storageService;

    public function __construct(PostService $postService, StorageService $storageService)
    {
        $this->postService = $postService;
        $this->storageService = $storageService;
    }

    public function index()
    {
        return $this->postService->videosIndex();
    }

    public function generatePresignedUrl(Request $request)
    {
        $user = auth()->user();
        $filename = $request->file('video')->getClientOriginalName(); // You can use the original file name or generate a unique one
        $filePath = 'videos/' . $user->id . '/' . $filename;
        // Generate pre-signed URL
        $url = $this->storageService->url($filePath);

        return response()->json([
            'url' => $url,
        ]);
    }

    public function uploadVideo(array $data)
    {
        $user = auth()->user();
        $videoFile = $data['video'];

        $videoPath = $this->storageService->storeMedia($videoFile, 'videos', $user->id);
        $post = $this->postService->createPost($user, 'video', $data['description'], $data['title'], $data['category_ids']);


        // Create the Video model and save the duration
        Video::create([
            'post_id' => $post->id,
            'url' => $videoPath,
        ]);

        // Dispatch background job to enrich the video
        Log::info('Dispatching ProcessVideoJob...');
        ProcessVideoJob::dispatch($videoPath, $post);

        return new PostResource($post);
    }

    public function getVideoDuration(string $videoPath)
    {
        $response = Http::post('https://r7ma7ckd5tmzz2xhdq6fqkx3sm0nwpge.lambda-url.us-east-2.on.aws/', [
            'bucket' => 'qahweh',
            'key' => $videoPath,
        ]);

        if ($response->successful()) {
            return $response->json('duration'); // Contains 'duration' and 'message'
        } else {
            // Handle failure (log it, throw exception, etc.)
            return response()->json([
                'error' => 'Failed to get video duration',
                'details' => $response->body(),
            ], $response->status());
        }
    }

    public function generateThumbnail(string $videoPath): ?string
    {
        $response = Http::post('https://wcx4jmby7o5mmnqidaafio2ahy0kuszh.lambda-url.us-east-2.on.aws/', [
            'bucket' => 'qahweh',
            'key' => $videoPath,
        ]);

        if ($response->successful()) {
            return $response->json('thumbnail_url');
        } else {
            // Log the error and return null to indicate failure
            Log::error('Failed to generate thumbnail', [
                'video_path' => $videoPath,
                'response' => $response->body(),
            ]);
            return null;
        }
    }


    public function deleteVideo(Video $video): void
    {
        $this->storageService->delete($video->url);
        $video->post->delete();
    }


    public function getVideoUrl(Video $video): string
    {
        return $this->storageService->url($video->url);
    }
}
