<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $unread = ContactMessage::whereNull('read_at')->count();

        return [
            Stat::make('Unread messages', $unread)
                ->description(ContactMessage::whereNull('replied_at')->count().' awaiting reply')
                ->icon('heroicon-o-envelope')->color($unread ? 'danger' : 'success')
                ->url(ContactMessageResource::getUrl()),
            Stat::make('Projects', Project::count())
                ->description(Project::where('is_published', true)->count().' published')
                ->icon('heroicon-o-rectangle-group')->color('primary')->url(ProjectResource::getUrl()),
            Stat::make('Services', Service::count())
                ->description(Service::where('is_published', true)->count().' published')
                ->icon('heroicon-o-wrench-screwdriver')->color('info')->url(ServiceResource::getUrl()),
            Stat::make('Testimonials', Testimonial::count())
                ->description(Testimonial::where('is_published', true)->count().' published')
                ->icon('heroicon-o-chat-bubble-left-right')->color('warning')->url(TestimonialResource::getUrl()),
        ];
    }
}
