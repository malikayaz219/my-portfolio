<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('read_at')->label('Read')->boolean()
                    ->getStateUsing(fn (ContactMessage $r) => $r->read_at !== null),
                TextColumn::make('name')->searchable()->weight(fn (ContactMessage $r) => $r->read_at ? null : 'bold'),
                TextColumn::make('email')->searchable(),
                TextColumn::make('service')->toggleable(),
                TextColumn::make('budget')->toggleable(),
                IconColumn::make('replied_at')->label('Replied')->boolean()
                    ->getStateUsing(fn (ContactMessage $r) => $r->replied_at !== null),
                TextColumn::make('created_at')->label('Received')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('unread')->label('Unread only')
                    ->queries(true: fn ($q) => $q->whereNull('read_at'), false: fn ($q) => $q->whereNotNull('read_at'), blank: fn ($q) => $q),
            ])
            ->headerActions([
                Action::make('exportCsv')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')
                    ->action(fn () => static::export(ContactMessage::query()->latest()->get())),
            ])
            ->recordActions([EditAction::make()->label('Open')->icon('heroicon-o-eye')->iconButton()->tooltip('Open')])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markRead')->label('Mark as read')
                        ->action(fn (Collection $records) => $records->each->update(['read_at' => now()])),
                    BulkAction::make('markReplied')->label('Mark as replied')
                        ->action(fn (Collection $records) => $records->each->update(['replied_at' => now()])),
                    BulkAction::make('exportSelected')->label('Export CSV')
                        ->action(fn (Collection $records) => static::export($records)),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function export(Collection $records)
    {
        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Received', 'Name', 'Email', 'Phone', 'Company', 'Service', 'Budget', 'Message', 'Read', 'Replied']);
            foreach ($records as $m) {
                // Prefix formula characters so spreadsheet apps do not execute them.
                $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;
                fputcsv($out, array_map($safe, [
                    $m->created_at?->toDateTimeString(), $m->name, $m->email, $m->phone, $m->company,
                    $m->service, $m->budget, $m->message, $m->read_at?->toDateTimeString(), $m->replied_at?->toDateTimeString(),
                ]));
            }
            fclose($out);
        }, 'messages-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
