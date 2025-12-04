<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class TopContentTable extends BaseWidget
{
    protected static ?string $heading = 'Top Performing Content';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Post::withCount(['plays', 'reactions'])
                    ->orderBy('plays_count', 'desc')
                    ->orderBy('reactions_count', 'desc')
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->limit(30),
                
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'video' => 'info',
                        'podcast' => 'warning',
                        'live_stream' => 'danger',
                        default => 'gray',
                    }),
                
                TextColumn::make('user.first_name')
                    ->label('Creator')
                    ->searchable(),
                
                TextColumn::make('plays_count')
                    ->label('Plays')
                    ->sortable()
                    ->icon('heroicon-m-play'),
                
                TextColumn::make('reactions_count')
                    ->label('Reactions')
                    ->sortable()
                    ->icon('heroicon-m-heart'),
                
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])
            ->paginated(false)
            ->defaultSort('plays_count', 'desc');
    }
}
