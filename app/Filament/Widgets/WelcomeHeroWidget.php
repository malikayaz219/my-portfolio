<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use Filament\Widgets\Widget;

class WelcomeHeroWidget extends Widget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected string $view = 'filament.widgets.welcome-hero';

    protected function getViewData(): array
    {
        $week = ContactMessage::where('created_at', '>=', now()->subDays(7))->count();

        return [
            'name' => explode(' ', (string) auth()->user()?->name)[0],
            'week' => $week,
            'unread' => ContactMessage::whereNull('read_at')->count(),
            'projects' => Project::where('is_published', true)->count(),
            'services' => Service::where('is_published', true)->count(),
        ];
    }
}
