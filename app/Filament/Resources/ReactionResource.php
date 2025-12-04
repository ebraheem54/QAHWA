<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReactionResource\Pages;
use App\Filament\Resources\ReactionResource\RelationManagers;
use App\Models\Reaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReactionResource extends Resource
{
    protected static ?string $model = Reaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Posts';

    protected static ?string $label = 'Reaction';
    protected static ?string $pluralLabel = 'Reactions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'first_name')
                    ->label('User')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('reactable_type')
                    ->options([
                        'App\Models\Post' => 'Post',
                        'App\Models\Comment' => 'Comment',
                    ])
                    ->label('Reactable Type')
                    ->required()
                    ->reactive(),
                Forms\Components\Select::make('reactable_id')
                    ->label('Reactable ID')
                    ->required()
                    ->searchable(),
                Forms\Components\Select::make('reaction_type')
                    ->options([
                        'like' => 'Like',
                        'dislike' => 'Dislike',
                        'lovely' => 'Lovely',
                        'angrly' => 'Angry',
                        'funny' => 'Funny',
                        'support' => 'Support',
                    ])
                    ->label('Reaction Type')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.first_name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reactable_type')
                    ->label('Reactable Type')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => class_basename($state)),
                Tables\Columns\TextColumn::make('reactable_id')
                    ->label('Reactable ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reaction_type')
                    ->label('Reaction Type')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'like' => 'success',
                        'dislike' => 'danger',
                        'lovely' => 'warning',
                        'angrly' => 'danger',
                        'funny' => 'info',
                        'support' => 'primary',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('reaction_type')
                    ->options([
                        'like' => 'Like',
                        'dislike' => 'Dislike',
                        'lovely' => 'Lovely',
                        'angrly' => 'Angry',
                        'funny' => 'Funny',
                        'support' => 'Support',
                    ]),
                Tables\Filters\SelectFilter::make('reactable_type')
                    ->options([
                        'App\Models\Post' => 'Post',
                        'App\Models\Comment' => 'Comment',
                    ]),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReactions::route('/'),
            'create' => Pages\CreateReaction::route('/create'),
            'edit' => Pages\EditReaction::route('/{record}/edit'),
        ];
    }
}
