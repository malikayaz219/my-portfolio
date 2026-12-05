<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->weight('medium')->description(fn ($record) => $record->company),
                TextColumn::make('is_published')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Published' : 'Draft')->color(fn ($state) => $state ? 'success' : 'gray'),
            ])
            ->paginationPageOptions([10, 25, 50])
            ->recordActions([EditAction::make()->iconButton()->tooltip('Edit'), DeleteAction::make()->iconButton()->tooltip('Delete')])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
