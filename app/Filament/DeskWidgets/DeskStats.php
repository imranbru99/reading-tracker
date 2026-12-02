<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReadingLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Reading', (string) ReadingLog::query()->count())
                ->description('Pagecount records')
                ->color('primary'),
        ];
    }
}
