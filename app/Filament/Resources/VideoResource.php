<?php

namespace App\Filament\Resources;

use App\Models\Video;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use App\Filament\Resources\VideoResource\Pages;
use App\Filament\Resources\VideoResource\RelationManagers;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'Posts';

    protected static ?string $label = 'Video';
    protected static ?string $pluralLabel = 'Videos';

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
            TextInput::make('post.duration')
                ->label('Duration (seconds)')
                ->numeric(),
            FileUpload::make('url')
                ->disk('s3')
                ->directory('videos')
                ->acceptedFileTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv'])
                ->preserveFilenames()
                ->label('Video File')
                ->default(fn ($record) => $record?->url)
                ->required(),
            FileUpload::make('thumbnail_url')
                ->disk('s3')
                ->directory('videos/thumbnails')
                ->image()
                ->imagePreviewHeight('150')
                ->preserveFilenames()
                ->label('Thumbnail Image')
                ->default(fn ($record) => $record?->thumbnail_url),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('signed_thumbnail')
                ->label('Thumbnail')
                ->disk('s3'),  
            TextColumn::make('post.title')
                ->label('Title')
                ->searchable()
                ->sortable(),
            TextColumn::make('post.description')
                ->label('Description')
                ->limit(50),
            TextColumn::make('post.duration')
                ->label('Duration (s)')
                ->sortable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Tables\Actions\Action::make('open_video')
            ->label('Open Video')
            ->icon('heroicon-o-play')
            ->url(fn (Video $record) => $record->signed_url)
            ->openUrlInNewTab()
            ->color('primary'),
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
            'index'  => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'),
            'edit'   => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
