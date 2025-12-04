<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Post;
use App\Models\Video;
use App\Models\Podcast;
use App\Models\Comment;
use App\Models\Reaction;
use App\Models\PostPlay;
use App\Models\Follow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Total Posts', Post::count())
                ->description('All content posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Videos', Video::count())
                ->description('Video content')
                ->descriptionIcon('heroicon-m-video-camera')
                ->color('info'),

            Stat::make('Podcasts', Podcast::count())
                ->description('Audio content')
                ->descriptionIcon('heroicon-m-microphone')
                ->color('warning'),

            Stat::make('Comments', Comment::count())
                ->description('User interactions')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('success'),

            Stat::make('Reactions', Reaction::count())
                ->description('User reactions')
                ->descriptionIcon('heroicon-m-heart')
                ->color('danger'),

            Stat::make('Post Plays', PostPlay::count())
                ->description('Content views')
                ->descriptionIcon('heroicon-m-play')
                ->color('info'),

            Stat::make('Follows', Follow::count())
                ->description('User connections')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('warning'),
        ];
    }
}
