<?php

namespace App\Http\Controllers\Api\V1\interactions;

use App\Http\Controllers\Controller;
use App\Http\Requests\interactions\ReactionRequest;
use App\Models\Post;
use App\Services\ApiResponseService;
use App\Services\ReactionService;
use Exception;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{

    protected $reactionService, $apiResponseService;

    public function __construct(ReactionService $reactionService, ApiResponseService $apiResponceService)
    {
        $this->reactionService = $reactionService;
        $this->apiResponseService = $apiResponceService;
    }

    public function reactionPost(ReactionRequest $request, Post $post)
    {
        try {
            $reaction = $this->reactionService->reactionsPosts($request->validated()['reaction_type'], $post);
            if ($reaction) {
                return $this->apiResponseService->success($reaction, 'succssful', 201);
            }
            return $this->apiResponseService->error('somthing went wrong', 200);
        } catch (Exception $e) {
            return $this->apiResponseService->error('somthing went wrong', 500);
        }
    }

    public function showPostReaction(Post $post)
    {
        try {
            $reaction = $this->reactionService->showPostReactions($post);
            if (!$reaction) {
                return $this->apiResponseService->success('true', 'there is no reaction on this post yet', 200);
            }
            return $this->apiResponseService->success($reaction, 'all reaction on the post :', 200);
        } catch (Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function reactionComment(ReactionRequest $request,string $comment_id)
    {
        try {
            $reaction = $this->reactionService->reactionComments($request->validated()['reaction_type'], $comment_id);
            if ($reaction) {
                return $this->apiResponseService->success($reaction, 'succssful', 201);
            }
            return $this->apiResponseService->error('somthing went wrong', 200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }


    public function showCommentReaction(string $comment_id)
    {
         try{
            $reaction=$this->reactionService->showCommentReactions($comment_id);
            if(!$reaction) {
                return $this->apiResponseService->success('true', 'there is no reaction on this comment yet', 200);
            }
             return $this->apiResponseService->success($reaction, 'all reaction on the comment :', 200);
         } catch (Exception $e) {
             return $this->apiResponseService->error('somthing went wrong', 500);
         }
    }

    public function getSummary(Post $post)
    {
        $postReactions = $post->reactions()->get();
        $likesCount = $postReactions->where('reaction_type', 'like')->count();
        $dislikeCount = $postReactions->where('reaction_type', 'dislike')->count();
        $userReaction = $postReactions->where('user_id', Auth::id())->first()->reaction_type ?? null;
        return response()->json(['likes' => $likesCount, 'dislikes' => $dislikeCount, 'userReaction' => $userReaction]);
    }
}
