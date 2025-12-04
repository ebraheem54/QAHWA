<?php

namespace App\Services;

use App\Models\CategoryPost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;


class HomepageService
{
    public function getVideos()
    {
        $user = Auth::user(); 

        $fromCategories = $this->getPostsFromSimilarCategories($user, 'video');
        $fromAuthors    = $this->getPostsFromViewedAuthors($user, 'video');
        $fromCategoriesIds=$fromCategories->pluck('id');
        $fromAuthorsIds=$fromAuthors->pluck('id');
        $allVideos=Post::where('type','video')
        ->whereNotIn('id',$fromCategoriesIds)
        ->whereNotIn('id',$fromAuthorsIds);
     return $this->mergeRecommendations($fromCategories, $fromAuthors,$allVideos, 10, 'video');
    }

    public function getPodcasts()
    {
        $user = Auth::user();

        $fromCategories = $this->getPostsFromSimilarCategories($user, 'podcast');
        $fromAuthors    = $this->getPostsFromViewedAuthors($user, 'podcast');
        $fromCategoriesIds=$fromCategories->pluck('id');
        $fromAuthorsIds=$fromAuthors->pluck('id');
        $allPodcast=Post::where('type','podcast')
        ->whereNotIn('id',$fromCategoriesIds)
        ->whereNotIn('id',$fromAuthorsIds);
        return  $this->mergeRecommendations($fromCategories, $fromAuthors,$allPodcast, 10, 'podcast');

    
    }

    public function getLivestreams()
    {
        $user = Auth::user();

        $fromCategories = $this->getPostsFromSimilarCategories($user, 'livestream');
        $fromAuthors    = $this->getPostsFromViewedAuthors($user, 'livestream');
        $fromCategoriesIds=$fromCategories->pluck('id');
        $fromAuthorsIds=$fromAuthors->pluck('id');
        $allLivestream=Post::where('type','livestream')
        ->whereNotIn('id',$fromCategoriesIds)
        ->whereNotIn('id',$fromAuthorsIds);
        return $this->mergeRecommendations($fromCategories, $fromAuthors, $allLivestream,10, 'podcast');


    }

    public function videoSuggestions(string $post_id)
    {
        $videos=$this->getVideoSuggestions($post_id)->with('video');
        $postIds=$videos->pluck('id');
        $restVideos=Post::where('type','video')
        ->whereNotIn('id',$postIds)->with('video');
        $allVideos = $videos->union($restVideos);
        return $allVideos->paginate(10);
    }

    public function getVideoSuggestions(string $post_id)
    {
      
        $categoryIds=CategoryPost::where('post_id',$post_id)
        ->pluck('category_id')
        ->flatten()
        ->unique();

         
        if($categoryIds->isEmpty())
        {
            
            return Post::query()->where('type','video');
        }
        return Post::where('type','video')
        ->whereHas('categories',fn($q) => $q->whereIn('categories.id',$categoryIds));
    }

    protected function getPostsFromSimilarCategories(User $user, string $type)
    {
       
        $categoryIds = $user->postPlays()
            ->with('categories')
            ->get()
            ->pluck('categories.*.id')
            ->flatten()
            ->unique();
        if ($categoryIds->isEmpty()) {
            return Post::query()->where('type', $type);
        }

        return Post::where('type', $type)
            ->whereHas('categories', fn($q) => $q->whereIn('categories.id', $categoryIds));
    }

protected function getPostsFromViewedAuthors(User $user, string $type)
{
    $authorIds = $user->postPlays()
        ->pluck('posts.user_id') // fix ambiguous column
        ->unique();

    if ($authorIds->isEmpty()) {
        return Post::query()->where('type', $type);
    }

    return Post::where('type', $type)
        ->whereIn('user_id', $authorIds);
}


protected function mergeRecommendations($query1, $query2,$query3, int $perPage = 10, string $type)
{
    $posts = $query1->with($type)->get()
        ->merge($query2->with($type)->get())
        ->merge($query3->with($type)->get())
        ->unique('id')
        ->sortByDesc('created_at')
        ->values();
  
    $page = LengthAwarePaginator::resolveCurrentPage();
    $items = $posts->slice(($page - 1) * $perPage, $perPage)->all();

    return new LengthAwarePaginator(
        $items,
        $posts->count(),
        $perPage,
        $page,
        ['path' => request()->url(), 'query' => request()->query()]
    );
}
}