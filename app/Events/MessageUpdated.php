<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class MessageUpdated  implements ShouldBroadcastNow
{
    use InteractsWithSockets;
    protected $message;

    public function __construct(Message $message)
    {
         $this->message = $message;
        
    }

    public function broadcastOn(): PresenceChannel
    {
        
         return new PresenceChannel('chat.' . $this->message->chat_id);
    }

    public function broadcastAs(): string
    {
        return 'message.updated';
    }

public function broadcastWith(): array
{ 

    return [
        'id' => $this->message->id,
        'sender' => [
            'id' => $this->message->sender->id,
            'name' => $this->message->sender->fullname,
        ],
        'content' => $this->message->content,
        'type' => $this->message->message_type,
        'mediaInfo' => $this->message->file_path ? [
            'url' => Storage::url($this->message->file_path),
            'size' => $this->message->size,
            'original_name' => $this->message->original_name,
            'mime_type' => $this->message->mime_type,
        ] : null,
        'createdAt' => $this->message->created_at->toIso8601String(),
    ];

  }

}  