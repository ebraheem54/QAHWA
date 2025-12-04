<?php

namespace App\Http\Controllers\Api\V1\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Videos\DeleteVideoRequest;
use App\Http\Requests\Videos\StoreVideoRequest;
use App\Http\Resources\PostResource;
use App\Models\Video;
use App\Services\PostPlayService;
use App\Services\VideoService;
use App\Services\PostService;


class VideoController extends Controller
{

    protected $videoService;

    public function __construct(VideoService $videoService)
    {
        $this->videoService = $videoService;

    }

    public function index()
    {
        $data = $this->videoService->index();
        return response()->json($data);
    }


    public function upload(StoreVideoRequest $request)
    {
        $video = $this->videoService->uploadVideo($request->validated());
        return response()->json([
            'message' => 'Video uploaded successfully!',
            'video' => $video,
        ]);
    }

    public function destroy(DeleteVideoRequest $request, Video $video)
    {
        $this->videoService->deleteVideo($video);

        return response()->json([
            'message' => 'Video deleted successfully.',
        ]);
    }



    public function show(Video $video)
    {
          $postService = new PostService();

        return response()->json($postService->play($video->post));
    }
}
