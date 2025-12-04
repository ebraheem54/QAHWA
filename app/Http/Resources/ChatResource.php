<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $authId = Auth::id();

        // default chat name
        $chatName = $this->name;

        // if it's private, replace with the other participant's full_name
        if ($this->type === 'private') {
            $otherUser = $this->participants
                ->firstWhere('id', '!=', $authId);

            if ($otherUser) {
                $chatName = $otherUser->full_name;
            }
        }

        return [
            'id' => $this->id,
            'name' => $chatName,
            'type' => $this->type,
            'description' => $this->description,
            'created_by' => $this->created_by,
            'created_at' => Carbon::parse($this->created_at)->toDateTimeString(),
            'count_participants' => $this->participants->count(),

            'participants' => $this->participants->map(function ($participant) {
                return [
                    'id' => $participant->id,
                    'full_name' => $participant->full_name, // accessor in User model
                    'profile_photo' => $participant->profile_photo,
                    'is_admin' => $participant->pivot->is_admin,
                    'joined_at' => Carbon::parse($participant->pivot->joined_at)->toDateTimeString(),
                ];
            }),

            // for list chats just show last message
          'last_message' => $this->whenLoaded('latestMessage', function () {
    $last = $this->latestMessage;

    return $last ? [
        'content' => $last->content,
        'createdAt' => $last->created_at->toIso8601String(),
        'sender' => [
            'id' => $last->sender->id,
            'name' => $last->sender->fullname,
        ],
    ] : null;
}),

        ];
    }
}
