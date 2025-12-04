<?php
namespace App\Http\Controllers\Api\V1\Chat;
use App\Models\Chat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Chat\AddGroupParticipantRequest;
use App\Http\Requests\Chat\LeaveGroupChatRequest;
use App\Http\Requests\Chat\PromoteAdminInGroupChatRequest;
use App\Http\Requests\Chat\RemoveGroupParticipantRequest;
use App\Http\Requests\Chat\StoreGroupChatRequest;
use App\Http\Resources\ChatMessageResource;
use App\Models\User;
use App\Services\ChatService;
use App\Services\ApiResponseService;
use Exception;
use App\Http\Resources\ChatResource;
use App\Http\Resources\MessageCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ChatController extends Controller
{
   protected $chatService, $apiResponseService;

   public function __construct(ChatService $chat_service, ApiResponseService $apiResponseService)
   {
      $this->chatService = $chat_service;
      $this->apiResponseService = $apiResponseService;
   }

   /**
    * Get a list of   all chats for the authenticated user.
    * Includes last message and participants.
    *
    * @param Request $request
    * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    */
   public function index(Request $request)
   {

      
      $chats = $request->user()->chats()
    ->with(['participants', 'latestMessage'])
    ->latest()
    ->get();

         

      return  ChatResource::collection($chats);
   }

   /**
    * Display messages for a specific chat.
    * !Excludes messages deleted by the current user.
    *
    * @param Chat $chat
    * @return JsonResponse
    */
   public function show(Chat $chat)
   {
      try {
         $userId = auth()->id();
         $messages =  $chat->messages()
            ->whereDoesntHave('deletedBy', function ($q) use ($userId) {
               $q->where('user_id', $userId);
            })
            ->with('sender')
            ->latest()
            ->paginate(10);

         return $this->apiResponseService->success(new MessageCollection($messages), "chat with messages", 200);
      } catch (\Exception $e) {
         return $this->apiResponseService->error("Failed to load messages", 500);
      }
   }


   /**
    * Create a new group chat.
    *
    * @param StoreGroupChatRequest $request
    * @return ChatResource
    */
    public function startGroup(StoreGroupChatRequest $request)
    {
      $data = $request->validated();
      $chat = $this->chatService->startGroupChat(
         $request->user(),
         $request['users'],
         $data
      );

      return new ChatResource($chat);
   }

   /**
    * Add participants to an existing group chat.
    *
    * @param AddGroupParticipantRequest $request
    * @param Chat $chat
    * @return JsonResponse
    */
   public function addParticipants(AddGroupParticipantRequest $request, Chat $chat)
   {

      return $this->handleRequest(function () use ($request, $chat) {
         $validated = $request->validated();
         $userIds = $validated['users'];
         $updatedChat = $this->chatService->addParticipants($chat, $userIds);
         return $this->apiResponseService->success($updatedChat, "Participants added successfully from ", 200);
      });
   }


   /**
    * Remove a participant from a group chat.
    *
    * @param RemoveGroupParticipantRequest $request
    * @param Chat $chat
    * @param User $user
    * @return JsonResponse
    */
   public function removeParticipants(RemoveGroupParticipantRequest $request, Chat $chat, User $user)
   {

      return $this->handleRequest(function () use ($user, $chat) {
         $removeMember = $this->chatService->removeMember($chat, $user);
         return $this->apiResponseService->success($removeMember,  "{$user->fullname} removed successfully from this group", 200);
      });
   }

           
   /**
    * Allow a user to leave a group chat.
    *
    * @param Chat $chat
    * @param LeaveGroupChatRequest $request
    * @return JsonResponse
    */
   public function leaveChat(Chat $chat, LeaveGroupChatRequest $request)
   {
      return $this->handleRequest(function () use ($chat) {
         $responseleaveChat = $this->chatService->leaveChat($chat, request()->user());
         return $this->apiResponseService->success($responseleaveChat,  'member leave  Successfully', 200);
      });
   }


   /**
    * Promote a user to admin within a group chat.
    *
    * @param Chat $chat
    * @param User $user
    * @param PromoteAdminInGroupChatRequest $request
    * @return JsonResponse
    */
   public function promoteToAdmin(Chat $chat, User $user, PromoteAdminInGroupChatRequest $request)
   {
      return $this->handleRequest(function () use ($chat, $user) {
         $chat = $this->chatService->promoteToAdmin($chat, $user);

         return $this->apiResponseService->success($chat, "User promoted to admin successfully", 200);
      });
   }



   protected function handleRequest(callable $callback): JsonResponse
   {
      try {

         return $callback();
      } catch (HttpException $e) {
         return $this->apiResponseService->error(
            $e->getMessage(),
            null,
            $e->getStatusCode()
         );
      } catch (RuntimeException $e) {
         Log::error($e);
         return $this->apiResponseService->error(
            "Something went wrong",
            null,
            $e->getCode()
         );
      } catch (Exception $e) {
         Log::error($e);
         return $this->apiResponseService->error('server error', null, 500);
      }
   }



   // s
   public function startPrivate(Request $request)
{
    $receiver = User::findOrFail($request->user_id);
    $chat = $this->chatService->startPrivateChat($request->user(), $receiver);
    return response()->json($chat);
}

}