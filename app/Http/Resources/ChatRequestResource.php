<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatRequestResource extends JsonResource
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
             'sender' => [
                'id' => $this->sender->id,
                'fullname' => $this->sender->fullname,
                'profile_photo' => $this->sender->profile_photo,
             ],
          
        ];
    }
}