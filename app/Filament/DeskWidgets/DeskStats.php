<?php

namespace App\Filament\DeskWidgets;

use App\Models\FinReport;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Reports', (string) FinReport::query()->count())
                ->description('Finreport records')
                ->color('primary'),
        ];
    }
}
