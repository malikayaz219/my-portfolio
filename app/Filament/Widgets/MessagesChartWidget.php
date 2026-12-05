<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Widgets\ChartWidget;

class MessagesChartWidget extends ChartWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Enquiries';

    protected ?string $description = 'Messages received in the last 7 days';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '170px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $counts = ContactMessage::where('created_at', '>=', $days->first())->get()->countBy(fn ($m) => $m->created_at->toDateString());

        return [
            'datasets' => [[
                'label' => 'Messages',
                'data' => $days->map(fn ($d) => $counts[$d->toDateString()] ?? 0)->all(),
                'backgroundColor' => '#7367F0',
                'borderRadius' => 6,
                'borderSkipped' => false,
            ]],
            'labels' => $days->map(fn ($d) => $d->format('D'))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
