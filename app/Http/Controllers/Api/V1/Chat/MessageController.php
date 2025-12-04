<?php

namespace App\Http\Controllers\Api\V1\Chat;

 
use App\Services\MessageService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Messages\DeleteMessageForAllRequest;
use App\Http\Requests\Messages\DeleteMessageRequest;
use App\Http\Requests\Messages\DeleteMessageRequestt;
use App\Http\Requests\Messages\StoreMessageRequest;
use App\Http\Requests\Messages\UpdateMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Chat;
use App\Models\Message;
use App\Services\ApiResponseService;
use Illuminate\Support\Facades\Log;
class MessageController extends Controller
{     

     protected  $apiResponseService,$messageService ;

    public function __construct(  ApiResponseService $apiResponceService ,MessageService $messageService)
    {
        $this->apiResponseService = $apiResponceService;
               $this->messageService = $messageService;

    }

  
    public function store(StoreMessageRequest $request, MessageService $service, Chat $chat)
    { 
        $message = $service->sendMessage($request->validated() , $chat->id);
       
        return $this->apiResponseService->success(new MessageResource( $message),'Message Sent Successfuly',200);
    }

    
    public function update(UpdateMessageRequest $request,Chat $chat,Message $message){
       $validatedData= $request->validated(); 
      $message = $this->messageService->updateMessage($validatedData,$chat,$message);
      return $this->apiResponseService->success(new MessageResource( $message),'Message updated Successfully',200);
      }
    
   public function delete(DeleteMessageRequest $request,Chat $chat,Message $message){
     $user = $request->user();
     
      $deleteMessage = $this->messageService->deleteMessageForUser($user,$chat,$message);
      return $this->apiResponseService->success($deleteMessage,'Message deleted successfully',200);
   }

  public function  deleteFromAllUser(DeleteMessageForAllRequest $request,Chat $chat,Message $message)
   {
    $messageIdDeleted = $this->messageService->deleteFromAllUser($message,$chat);
   return $this->apiResponseService->success($messageIdDeleted,'message Deleted Successfully from all',200); 
  }

  public function markAsSeen(Chat $chat)  
  {
    $user = auth()->user();
    $updated = $this->messageService->markMessagesAsSeen($chat, $user);

    return response()->json([
        'success' => true,
        'updated_messages' => $updated
    ]);
  }
}