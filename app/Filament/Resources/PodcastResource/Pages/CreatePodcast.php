<?php

namespace App\Filament\Resources\PodcastResource\Pages;

use App\Filament\Resources\PodcastResource;
use App\Models\Post;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePodcast extends CreateRecord
{
    protected static string $resource = PodcastResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Create the post first
        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $data['post']['title'] ?? 'Untitled Podcast',
            'description' => $data['post']['description'] ?? '',
            'type' => 'podcast',
        ]);

        // Set the post_id for the podcast
        $data['post_id'] = $post->id;

        // Remove the post data from the podcast data
        unset($data['post']);

        return $data;
    }
}
