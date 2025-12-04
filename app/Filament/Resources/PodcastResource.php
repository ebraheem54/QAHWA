<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PodcastResource\Pages;
use App\Filament\Resources\PodcastResource\RelationManagers;
use App\Models\Podcast;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Image;


class PodcastResource extends Resource
{
    protected static ?string $model = Podcast::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationGroup = 'Posts';

    protected static ?string $label = 'Podcast';
    protected static ?string $pluralLabel = 'Podcasts';

    public static function form(Form $form): Form
    {
    return $form->schema([
        TextInput::make('post.title')
            ->label('Title')
            ->required()
            ->maxLength(255),
        TextInput::make('post.description')
            ->label('Post Description')
            ->maxLength(255),
        Textarea::make('detailed_description')
            ->label('Detailed Description')
            ->maxLength(65535),
        FileUpload::make('image_url')
            ->disk('s3')
            ->directory('podcasts')
            ->image()
            ->imagePreviewHeight('150')
            ->preserveFilenames()
            ->label('Image File')
            ->default(fn ($record) => $record?->image_url),
        FileUpload::make('audio_url')
            ->disk('s3')
            ->directory('podcasts')
            ->acceptedFileTypes(['audio/mpeg', 'audio/mp3'])
            ->preserveFilenames()
            ->label('Audio File')
            ->default(fn ($record) => $record?->audio_url),
    ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([   
                ImageColumn::make('signed_image_url')
                    ->label('Image')
                    ->disk('s3'),
                TextColumn::make('post.title')
                    ->label('Title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('detailed_description')
                    ->label('Detailed Description')
                    ->limit(250),
                TextColumn::make('post.description')
                    ->label('Post Description')
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('open_podcast')
                    ->label('Open Podcast')
                    ->icon('heroicon-o-play')
                    ->url(fn (Podcast $record) => $record->signed_audio_url)
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\CommentsRelationManager::class,
            RelationManagers\ReactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPodcasts::route('/'),
            'create' => Pages\CreatePodcast::route('/create'),
            'edit' => Pages\EditPodcast::route('/{record}/edit'),
        ];
    }
}
