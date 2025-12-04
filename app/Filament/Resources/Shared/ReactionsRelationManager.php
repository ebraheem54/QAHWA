<?php

namespace App\Filament\Resources\Shared;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

abstract class ReactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'reactions';

    protected static ?string $recordTitleAttribute = 'reaction_type';

    protected static string $reactableType = 'App\Models\Post';
    protected static string $reactableIdField = 'post_id';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'first_name')
                    ->label('User')
                    ->searchable()
                    ->preload()
                    ->required(),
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

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['reactable_type'] = static::$reactableType;
        $data['reactable_id'] = $this->getOwnerRecord()->{static::$reactableIdField};
        
        return $data;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.first_name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('reaction_type')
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
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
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
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
