<?php

namespace App\Events;

use App\Models\ChatRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatRequestAccepted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ChatRequest $chatRequest;

    public function __construct(ChatRequest $chatRequest)
    {
        $this->chatRequest = $chatRequest;
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('user.' . $this->chatRequest->sender_id);
    }

         public function broadcastAs(): string
    {
        return 'ChatRequestAccepted';
    }


    public function broadcastWith(): array
    {
        return [
            'id' => $this->chatRequest->id,
               'sender' => [
                        'id' => $this->chatRequest->sender->id,
                        'fullName' => $this->chatRequest->sender->fullname, // accessor  
                        'profile_photo' => $this->chatRequest->sender->profile_photo,
     
                    ],
            'status' => $this->chatRequest->status,
        ];
    }
}