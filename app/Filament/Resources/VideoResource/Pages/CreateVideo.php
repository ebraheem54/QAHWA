<?php

namespace App\Filament\Resources\VideoResource\Pages;

use App\Filament\Resources\VideoResource;
use App\Models\Post;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateVideo extends CreateRecord
{
    protected static string $resource = VideoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Create the post first
        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $data['post']['title'] ?? 'Untitled Video',
            'description' => $data['post']['description'] ?? '',
            'duration' => $data['post']['duration'] ?? null,
            'type' => 'video',
        ]);

        // Set the post_id for the video
        $data['post_id'] = $post->id;

        // Remove the post data from the video data
        unset($data['post']);

        return $data;
    }
}
