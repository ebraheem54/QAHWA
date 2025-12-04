<?php

namespace App\Http\Resources;

use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class PostPlayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   
public function toArray(Request $request): array
{
    $audio = null;
    $image = null;
    $profilePhoto = $this->user->profile_photo ??null   ;

        $storage = App::make(StorageService::class);

    if ($this->type === 'video' && $this->video) {
        $audio = $this->video->video_url ?? null;
        $image = $this->video->thumbnail_url ?? null;
    }

    if ($this->type === 'podcast' && $this->podcast) {
        $audio = $this->podcast->audio_url ?? null;
        $image = $this->podcast->image_url ?? null;
    }

    return [
        'id' => $this->id,
        'type' => $this->type ?? null,
        'title' => $this->title ?? null,
        'description' => $this->description ?? null,
        'duration' => $this->duration ?? null,
        'user_id' => $this->user?->id ?? null,
        'user_name' => $this->user?->fullName ?? null,
        'profile_photo' => ($profilePhoto) ? $storage->url($this->user->profile_photo) : null,
        'audio_url' =>  $audio ? $storage->url($audio) : null,
        'image_url' => $image=$storage->url($image)??null,
        'created_at' => $this->created_at?->toDateTimeString() ?? null,
];


}
}