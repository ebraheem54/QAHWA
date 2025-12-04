<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class UserGrowthChart extends ChartWidget
{
    protected static ?string $heading = 'User Growth';

    protected function getData(): array
    {
        $days = collect();
        $userCounts = collect();
        
        // Get data for the last 30 days
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = User::whereDate('created_at', $date)->count();
            
            $days->push($date->format('M d'));
            $userCounts->push($count);
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Users',
                    'data' => $userCounts->toArray(),
                    'borderColor' => '#8F5B3D',
                    'backgroundColor' => 'rgba(143, 91, 61, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $days->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
