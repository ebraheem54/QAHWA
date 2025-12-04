<?php

namespace App\Services;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PodcastPostResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\LiveStream;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\SearchHistory;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Cast\Array_;

class SearchService
{

    
 

public function searchUsers(string $qry)
{
    if (!$qry) {
        return false;
    }

    $users = User::where('id', '!=', Auth::id())
        ->where(function ($q) use ($qry) {
            $q->where('first_name', 'like', "%$qry%")
              ->orWhere('last_name', 'like', "%$qry%");
        })
        ->withCount('followers') // adds 'followers_count'
        ->get();

    $this->createHistory($qry);

    return UserResource::collection($users);
}


    public function searchPosts(string $qry)
    {
        if(!$qry)
        {
            return false;
        }
        $post=Post::where('title','like','%'.$qry.'%')
        ->get();
        $this->createHistory($qry);
        return $post;
    }

    public function searchVideos(string $qry)
    {
        if(!$qry)
        {
            return false;
        }
        $video=Post::where('title','like','%'.$qry.'%')
        ->where('type','video')
        ->get();
        $this->createHistory($qry);
        return $video;
    }

    public function searchPodcasts(string $qry)
    {
        if(!$qry)
        {
            return false;
        }
        $podcast=Post::where('title','like','%'.$qry.'%')
        ->where('type','podcast')
        ->get();
        $this->createHistory($qry);
        return $podcast;
    }

    public function searchLivestreams(string $qry)
    {
        if(!$qry)
        {
            return false;
        }
        $livestram=Post::where('title','like','%'.$qry.'%')
        ->where('type','livestream')
        ->get();
        $this->createHistory($qry);
        return $livestram;
    }
    
    public function createHistory(string $qry)
    {
        $user_id = Auth::user()->id;
        $history=SearchHistory::where('user_id',$user_id)
        ->where('searchText',$qry)
        ->get();
        if($history->isEmpty())
        {
            SearchHistory::create([
            'user_id'=>$user_id,
            'searchText'=>$qry
        ]);
        }
    }

    public function showSearchLists()
    {
        $user_id=Auth::user()->id;
        $list=SearchHistory::where('user_id',$user_id)
        ->get(
            ['searchText', 'id']);

        return $list;
    }

public function searchDeletes(string $search_id)
{
    $user_id = Auth::id();

    // Find the specific search entry
    $search = SearchHistory::where('user_id', $user_id)
        ->where('id', $search_id)
        ->first();

    if (!$search) {
        return false; // Not found
    }

    $search->delete(); // Delete the model
    return true;
}

}
