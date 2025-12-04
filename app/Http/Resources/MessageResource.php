<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MessageResource extends JsonResource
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
            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->fullname
            ],
            'content' => $this->content,
            'mediaInfo' => $this->when($this->file_path, function () {
                return [
                    'url' => Storage::url($this->file_path),
                    'size' => $this->size,
                    'originalName' => $this->original_name,
                    'mimeType' => $this->mime_type
                ];
            }),
            'createdAt' => $this->created_at->toIso8601String(),

            'replayTo' => $this->when($this->reply_to,function(){
                return new MessageResource($this->replyTo);
            })
            // You can add more fields here if needed
        ];
    }
}