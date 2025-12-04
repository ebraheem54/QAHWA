<?php

namespace App\Services;

use App\Http\Resources\PodcastPostResource;
use App\Http\Resources\PostResource;
use App\Models\LiveStream;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\PostPlay;
use App\Models\User;
use App\Models\Video;

class PostService
{

    public function createPost(User $user , string $type , ?string $description = null, ?string $title, array $categoryIds): Post
    {

        $post = Post::create([
            'user_id' => $user->id,
            'type' => $type,
            'description' => $description,
            'title' =>$title,
        ]);

        $post->categories()->sync($categoryIds);
        return $post;
    }

    public function videosIndex()
    {
        $posts = Post::with(['video', 'user'])
            ->where('type', 'video')
            ->latest()->get();

        return $posts->map(function ($post) {
            return new PostResource($post);
        });
    }

    public function podcastIndex()
    {
        $posts = Post::with(['podcast', 'user'])
            ->where('type', 'podcast')
            ->latest()
            ->paginate(10);

        return PodcastPostResource::collection($posts);
    }

    public function play(Post $post)
    {
        $postPlayService = new PostPlayService();
        $postPlayService -> play($post);
        return new PostResource($post);
    }
}
