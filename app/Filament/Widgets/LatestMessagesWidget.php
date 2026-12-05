<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessagesWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest messages')
            ->query(ContactMessage::query()->latest()->limit(6))
            ->paginated(false)
            ->emptyStateHeading('No messages yet')
            ->emptyStateDescription('Enquiries from the contact form will show up here.')
            ->emptyStateIcon('heroicon-o-inbox')
            ->columns([
                IconColumn::make('read_at')->label('')->getStateUsing(fn (ContactMessage $r) => $r->read_at === null)
                    ->icon(fn (bool $state) => $state ? 'heroicon-s-envelope' : 'heroicon-o-envelope-open')
                    ->color(fn (bool $state) => $state ? 'danger' : 'gray'),
                TextColumn::make('name')->weight('bold'),
                TextColumn::make('email'),
                TextColumn::make('service')->placeholder('-'),
                TextColumn::make('created_at')->label('Received')->since(),
            ])
            ->recordActions([
                Action::make('open')->label('Open')->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (ContactMessage $r) => ContactMessageResource::getUrl('edit', ['record' => $r])),
            ])
            ->headerActions([
                Action::make('all')->label('View all')->url(ContactMessageResource::getUrl())->color('gray'),
            ]);
    }
}
