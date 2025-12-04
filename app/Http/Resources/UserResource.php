<?php

namespace App\Http\Resources;

use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;


class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $storage = App::make(StorageService::class);
        $profilePhoto = $this->profile_photo;
        return [
            'id' => $this->id,
            'full_name' => $this->fullName,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
    'followers' => $this->followers_count ?? 0,

            'profile_photo' => ($profilePhoto) ? $storage->url($this->profile_photo) : null,
            'email' => $this->email,
            'bio' => $this->bio,
            'joined_at' => $this->created_at
        ];
    }
}