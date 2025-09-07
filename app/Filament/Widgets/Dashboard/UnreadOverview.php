<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Message;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class UnreadOverview extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make(
                'Unread Message',
                Message::where('read', false)->count()
            ),
        ];
    }
}
