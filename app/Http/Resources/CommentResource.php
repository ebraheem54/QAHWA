<?php

namespace App\Http\Resources;

use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $storage = App::make(StorageService::class);
        $profilePhoto = $this->user->profile_photo;
        return [
            'id' => $this->id,
            'user_id' => $this->user->id,
            'author' => $this->user->fullName,
            'profile_photo' => ($profilePhoto) ? $storage->url($profilePhoto) : null,
            'description' => $this->description,
            'created_at' => $this->created_at
        ];
    }
}
