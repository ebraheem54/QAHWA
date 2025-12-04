<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
 use Illuminate\Foundation\Events\Dispatchable;
 use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class MessageDeletedForUser implements ShouldBroadcastNow 
{

    use Dispatchable, InteractsWithSockets, SerializesModels;

     
    public $messageId;

    public function __construct(int $messageId)
    {
        $this->messageId = $messageId;
    }
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
   
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('user.' . auth()->id());
    }
    
        public function broadcastAs(): string
    {
        return 'MessageDeleted';
    }


        public function broadcastWith(): array
    {
        return [
            'messageId' => $this->messageId,
        ];
    }
}