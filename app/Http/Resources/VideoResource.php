<?php

namespace App\Http\Resources;

use App\Models\Post;
use App\Services\StorageService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class VideoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        // should not be used and we should use VideoPost Resource.
        $storageService = App::make(StorageService::class);

        $post = Post::find($this->post_id);
        return [
            'id' => $this->id,
            'title' => $post->title,
            'description' => $post->descirption,
            'url' => $storageService->url($this->url),
            'post_id' => $post->id,
            'posted_at' => $post->created_at->toDateTimeString(),

        ];
    }
}
