<?php

namespace App\Filament\Resources\VideoResource\Pages;

use App\Filament\Resources\VideoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVideo extends EditRecord
{
    protected static string $resource = VideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load the post relationship to ensure it's available
        $this->record->load('post');
        
        // Add the post data to the form data so it displays in the fields
        $data['post'] = [
            'title' => $this->record->post->title ?? '',
            'description' => $this->record->post->description ?? '',
            'duration' => $this->record->post->duration ?? ''
        ];
        
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle the post updates
        if (isset($data['post'])) {
            $this->record->post->update([
                'title' => $data['post']['title'] ?? $this->record->post->title,
                'description' => $data['post']['description'] ?? $this->record->post->description,
                'duration' => $data['post']['duration'] ?? $this->record->post->duration,
            ]);
        }
        
        // Remove the post data from the video save data
        unset($data['post']);
        
        return $data;
    }
}
