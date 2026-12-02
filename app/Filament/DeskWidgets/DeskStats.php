<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamChatNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Chat notes', (string) TeamChatNote::query()->count())
                ->description('Chatnote records')
                ->color('primary'),
        ];
    }
}
