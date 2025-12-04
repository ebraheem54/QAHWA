<?php

namespace App\Http\Resources;

use App\Services\StorageService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;


class PodcastPostResource extends JsonResource
{
    public function toArray($request)
    {
        $storage = App::make(StorageService::class);

        return [
            'id' => $this->id,
            'title' => $this->title ?? null,
            'description' => $this->description,
            'image_url' => ($this->podcast->image_url) ? $storage->url($this->podcast->image_url) : null,
            'published_at' => $this->created_at,
            'user_id' => $this->user->id,
            'name' => $this->user->full_name,
            'profile_picture' => $this->user->profile_picture,

        ];
    }
}
