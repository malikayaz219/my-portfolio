<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UnreadMessagesWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Unread messages', ContactMessage::whereNull('read_at')->count())
                ->icon('heroicon-o-envelope')
                ->color('primary')
                ->url(ContactMessageResource::getUrl()),
            Stat::make('Total messages', ContactMessage::count())->icon('heroicon-o-inbox'),
            Stat::make('Awaiting reply', ContactMessage::whereNull('replied_at')->count())->icon('heroicon-o-clock'),
        ];
    }
}
