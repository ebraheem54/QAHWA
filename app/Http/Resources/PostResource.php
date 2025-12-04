<?php

namespace App\Http\Resources;

use App\Services\StorageService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public function toArray($request)
    {

        $storage = App::make(StorageService::class);
        $profilePhoto = $this->user->profile_photo;
        $base = [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'duration' =>$this->duration  ?? null,
            'user_id' => $this->user_id,
            'user_name' =>$this->user->fullName,
            'created_at' => $this->created_at,
            'profile_photo' => ($profilePhoto) ? $storage->url($this->user->profile_photo) : null,
        ];

        switch ($this->type) {
            case 'video':
                $base['url'] = $storage->url($this->video->url);
                $base['thumbnail_url'] = ($this->video->thumbnail_url) ? $storage->url($this->video->thumbnail_url) : null;
        
                break;

            case 'podcast':
                $storage = App::make(StorageService::class);
                $base['audio_url'] = $storage->url($this->podcast->audio_url);
                $base['image_url'] = $this->podcast->image_url ? $storage->url($this->podcast->image_url) : null;
                $base['detailed_description'] = $this->podcast->detailed_description;
                break;

            case 'livestream':
                $base['livestream'] = [
                    'stream_key' => $this->livestream->stream_key,
                    'status' => $this->livestream->status,
                ];
                break;
        }

        return $base;
    }
}
