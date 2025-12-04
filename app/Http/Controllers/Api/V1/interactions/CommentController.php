<?php

namespace App\Http\Controllers\Api\V1\interactions;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use App\Services\ApiResponseService;
use App\Services\CommentService;
use Exception;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //
    protected $commentService, $apiResponseService;

    public function __construct(CommentService $commentService, ApiResponseService $apiResponceService)
    {
        $this->commentService = $commentService;
        $this->apiResponseService = $apiResponceService;
     }
    public function createComment(Request $request,string $post_id)
    {
        try{
        $comment_id=$request->validate([
            'description'=>['required', 'string'],
        ]);
        $comment=$this->commentService->createComments($comment_id['description'],$post_id);
        if($comment)
        {
            return $this->apiResponseService->success($comment,'your comment has been added succssusfuly',200);
        }
        return $this->apiResponseService->error('your comment hasn\'t been added',400);
    }
    catch(Exception $e)
    {
        return $this->apiResponseService->error( 'somthing went wrong', 500);
    }
    }

    public function editComment(Request $request, Comment $comment)
    {
        try {
            $newComment = $request->validate([
                'description' => ['required', 'string'],
            ]);
            $comment = $this->commentService->editComments($newComment['description'], $comment);
            if ($comment) {
                return $this->apiResponseService->success($comment, 'your comment has been edited');
            }
            return $this->apiResponseService->error('you don\'t have a comment on this post yet',400);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function removeComment(string $comment_id)
    {
        try{
            $comment=$this->commentService->removeComments($comment_id);
            if($comment)
            {
                return $this->apiResponseService->success($comment,'your comment has been removed');
            }
            return $this->apiResponseService->error('you don\'t have a comment on this post yet',400);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }

    public function showAllCommentsOnThisPost(Post $post)
    {

        try {
            $postComment = $this->commentService->showAllCommentsOnThisPosts($post->id);
            if ($postComment == null) {
                return $this->apiResponseService->error($postComment, 'the post does\'t has a comment yet', 200);
            }
            return $this->apiResponseService->success(CommentResource::collection($postComment), 'all comments on this post', 200);
        }
        catch(Exception $e)
        {
            return $this->apiResponseService->error('somthing went wrong',500);
        }
    }
}
