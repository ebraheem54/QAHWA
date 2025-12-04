<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatRequestCreatedForSenderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'receiver' => [
                'id' => $this->receiver->id,
                'fullname' => $this->receiver->fullname,
                'profile_photo' => $this->receiver->profile_photo,
            ],
        ];
    } 
}