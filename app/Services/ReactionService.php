<?php
namespace App\Services;

use App\Models\Post;
use App\Models\Reaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ReactionService{

    public function reactionsPosts(string $reaction, Post $post)
    {
        $user_id = Auth::user()->id;
        $check = $this->checkPostReaction($post, $reaction);

        if (!$check) {
            $post->reactions()->create([
                'user_id' => $user_id,
                'reaction_type' => $reaction
            ]);
            /*
           $reaction=Reaction::create([
               'user_id'=>$user_id,
               'reactable_id'=>$post_id,
               'reactable_type'=>"Post",
               'reaction_type'=>$reaction,
           ]);
            */

        }
        return true;
    }

    public function editPostReactions(string $reaction,string $post_id)
    {
        $user_id=Auth::user()->id;
        $reaction_id=$this->reactionId($user_id,'Post',$post_id);
        if(!$reaction_id)
        {
            return false;
        }
        DB::table('reactions')
        ->where('id',$reaction_id)
        ->update([
            'reaction_type'=>$reaction
        ]);
        return true;
    }

    public function deletePostReactions(string $post_id)
        {
            $user_id=Auth::user()->id;
            $reaction_id=$this->reactionId($user_id,'Post',$post_id);
            if(!$reaction_id)
            {
                return false;
            }
            DB::table('reactions')
            ->where('id',$reaction_id)
            ->delete();
            return true;
        }

     public function showPostReactions(Post $post)
     {

         $reaction = $post->reactions()->get();
         if ($reaction == null) {
             return false;
         }
         return $reaction;
     }

    public function reactionComments(string $reaction,string $comment_id)
    {
        $user_id = Auth::user()->id;
        $check = $this->checkCommentReaction($user_id, "Comment", $comment_id, $reaction);
        if ($check === "create") {
            $reaction = Reaction::create([
                'user_id' => $user_id,
                'reactable_id' => $comment_id,
                'reactable_type' => "Comment",
                'reaction_type' => $reaction,
            ]);
            return true;
        }
        if ($check)
            return true;
        return false;
    }

    public function editCommentReactions(string $reaction, string $comment_id)
    {
        $user_id = Auth::user()->id;
        $reaction_id = $this->reactionId($user_id, 'Comment', $comment_id);
        if (!$reaction_id) {
            return false;
        }
        DB::table('reactions')
            ->where('id', $reaction_id)
            ->update([
                'reaction_type' => $reaction
            ]);
        return true;
    }

    public function deleteCommentReactions(string $comment_id)
    {
        $user_id = Auth::user()->id;
        $reaction_id = $this->reactionId($user_id, 'Comment', $comment_id);
        if (!$reaction_id) {
            return false;
        }
        DB::table('reactions')
            ->where('id', $reaction_id)
            ->delete();
        return true;
    }

    public function checkPostReaction(Post $post, string $reaction)
    {
        $existingReaction = $post->reactions()
            ->where('user_id', Auth::id())
            ->first();
        // dd($reactedUpon);
        /*
        $check=Reaction::where('user_id',$user_id)->
        where('reactable_id',$post_id)->
        where('reactable_type',$type)->first();
        if($check==null)
            return "create";
        if($check->reaction_type==$reaction)
        {
            $change=$this->deletePostReactions($post_id);
            if($change)
            return true;
        }
        if($check->reaction_type!=$reaction)
        {
            $check=$this->editPostReactions($reaction,$post_id);
            if($check)
            return true;
        }
        return false;
        */
        if (!$existingReaction) return false;
        if ($existingReaction->reaction_type == $reaction) {
            $existingReaction->delete();
            return true;
        }

        $existingReaction->update(['reaction_type' => $reaction]);
        return true;
    }

    public function checkCommentReaction(string $user_id, string $type, string $comment_id, string $reaction)
    {
        $check = Reaction::where('user_id', $user_id)->
        where('reactable_id', $comment_id)->
        where('reactable_type', $type)->first();
        if ($check == null)
            return "create";
        if ($check->reaction_type == $reaction) {
            $change = $this->deleteCommentReactions($comment_id);
            if ($change)
                return true;
        }
        if ($check->reaction_type != $reaction) {
            $check = $this->editCommentReactions($reaction, $comment_id);
            if ($check)
                return true;
        }
        return false;
    }

    public function reactionId(string $user_id,string $type,string $post_id)
    {
        $reaction_id=Reaction::where('user_id',$user_id)
        ->where('reactable_type',$type)
        ->where('reactable_id',$post_id)->pluck('id');
        if($reaction_id->isEmpty()){
            return false;
        }
        return $reaction_id;
    }

    public function showCommentReactions(string $comment_id)
    {
        $reaction=Reaction::where('reactable_id',$comment_id)
            ->where('reactable_type','Comment')
            ->get();
            if($reaction==null)
            {
                return false;
            }
            return $reaction;
    }


}
