<?php

namespace App\Filament\DeskWidgets;

use App\Models\MoodMark;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mood', (string) MoodMark::query()->count())
                ->description('Moodmark records')
                ->color('primary'),
        ];
    }
}
