<?php

namespace App\Services;

use App\Http\Resources\PostPlayResource;
use App\Http\Resources\PostResource;
use App\Models\LiveStream;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\PostPlay;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class PostPlayService{

   public function play(Post $post): bool
{
    $userId = Auth::id();
    if (!$userId) return false;
    $play = PostPlay::firstOrCreate([
        'user_id' => $userId,
        'post_id' => $post->id,
    ]);

    return $play->wasRecentlyCreated;
}


public function getPlayedPosts(?string $type = null)
{
    $userId = Auth::id();

    $posts = Post::with('user', 'video', 'podcast')
        ->whereHas('plays', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->when($type, function ($q) use ($type) {
            $q->where('type', $type);
        })
        ->paginate(5); // Pagination

     return $posts  ;
}

}