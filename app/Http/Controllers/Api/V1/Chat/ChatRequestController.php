<?php
namespace App\Http\Controllers\Api\V1\Chat;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChatRequest\AcceptChatRequest;
use App\Http\Requests\ChatRequest\RejectChatRequest;
use App\Http\Resources\ChatRequestCreatedForSenderResource;
use App\Http\Resources\ChatRequestResource;
use App\Models\Chat;
use App\Models\ChatRequest;
use App\Services\ApiResponseService;
use App\Services\ChatRequestService;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatRequestController extends Controller
 {

   protected $chatRequestService, $apiResponseService;

    public function __construct(ChatRequestService $chatRequestService, ApiResponseService $apiResponseService)
    {
        $this->chatRequestService = $chatRequestService;
        $this->apiResponseService = $apiResponseService;
    }

      /**
     * Display a listing of the resource.
     */

public function index()
{
    $userId = auth()->id();

    $chatRequests = ChatRequest::where('status', 'pending')
        ->where(function($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->orWhere('receiver_id', $userId);
        })
        ->with('sender')
        ->get();

    return $this->apiResponseService->success(
        ChatRequestResource::collection($chatRequests),
        'User chat requests retrieved successfully'
    );
  }

      
     /**
      * Store a newly created resource in storage.
      */
      public function store(Request $request)
      {
        $data = $request->validate([
         'receiver_id' => 'required|exists:users,id',
           ]);
          $chatRequest = $this->chatRequestService->create($data);
          return $this->apiResponseService->success(new ChatRequestCreatedForSenderResource ($chatRequest), 'Chat request created successfully', 200);
      }
      
    public function accept(AcceptChatRequest $request, ChatRequest $chatRequest)
     {
      $this->chatRequestService->accept($chatRequest);
    return $this->apiResponseService->success(null, 'Chat Request Accepted');
   }

     public function reject(RejectChatRequest $request,ChatRequest $chatRequest)
    {
        $this->chatRequestService->reject( $chatRequest);
        return $this->apiResponseService->success(null, 'Chat Request Rejected');
    }
        
 
}