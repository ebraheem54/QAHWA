<?php

namespace App\Services;

 use App\Events\ChatRequestAccepted;
use App\Events\ChatRequestCreated;
use App\Events\ChatRequestRejected;
use App\Models\Chat;
use App\Models\ChatRequest;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatRequestService {
    
    public function ChatRequest(){
        
    }

    public function create(array $data): ChatRequest
{
    $existing = ChatRequest::where('sender_id', Auth::id())
        ->where('receiver_id', $data['receiver_id'])
        ->where('status', 'pending')
        ->first();

    if ($existing) {
         return $existing;
    }

    $chatRequest = ChatRequest::create([
        'sender_id' => Auth::id(),
        'receiver_id' => $data['receiver_id'],
        'status' => 'pending',
    ]);

    $chatRequest->loadMissing('sender','receiver');
    broadcast(new ChatRequestCreated($chatRequest))->toOthers();
     return $chatRequest;
  }

    
      public function accept(ChatRequest $request)
    {
      $request->update(['status' => 'accepted']);
       $chatRequest = $request->fresh();
        $chatService = new ChatService();
 
            $chatService->startPrivateChat(auth()->user(),$chatRequest->sender);
            $chatRequest->loadMissing('sender','receiver');
        broadcast(new ChatRequestAccepted($chatRequest))->toOthers();
     }  

    // Reject chat request
    public function reject(ChatRequest $request): void
    {
        $request->update(['status' => 'rejected']);
         $chatRequest = $request->fresh();
            $chatRequest->loadMissing('sender','receiver');

      broadcast(new  ChatRequestRejected($chatRequest))->toOthers();
    
     }
}