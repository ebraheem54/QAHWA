<?php
namespace App\Services;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentService{

    public function createComments(string $description,string $post_id)
    {
        $user_id=Auth::user()->id;
        $comment=Comment::create([
            'user_id'=>$user_id,
            'post_id'=>$post_id,
            'description'=>$description
        ]);
        if($comment)
        {
            return true;
        }
        return false;
    }

    public function editComments(string $description, Comment $comment)
    {
        $user_id = Auth::user()->id;

        if ($comment->user->id !== $user_id) {
            return false;
        }
        $comment
            ->update([
                'description' => $description
            ]);
        return true;
    }

    public function removeComments(string $comment_id)
    {
        $user_id=Auth::user()->id;
        $comment=Comment::where('id',$comment_id)->where('user_id',$user_id)->first();

        if($comment==null)
        {
            return false;
        }
        DB::table('comments')
        ->where('id',$comment_id)
        ->delete();
        return true;
        }

        public function showAllCommentsOnThisPosts(string $post_id)
        {
            $comments=Comment::where('post_id',$post_id)->get();;
            $comments->toArray();
            if($comments==null)
            {
                return false;
            }
            return $comments;
        }
}
