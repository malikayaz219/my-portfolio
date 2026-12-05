<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('images'))
            ->columns([
                ImageColumn::make('cover')->label('')->state(fn ($record) => $record->images->first()?->url)->imageSize(44)
                    ->extraImgAttributes(['style' => 'border-radius:.5rem;object-fit:cover']),
                TextColumn::make('title')->searchable()->weight('medium')->description(fn ($record) => $record->industry),
                TextColumn::make('is_featured')->label('Featured')->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Featured' : '-')->color(fn ($state) => $state ? 'warning' : 'gray'),
                TextColumn::make('is_published')->label('Status')->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Published' : 'Draft')->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->paginationPageOptions([10, 25, 50])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make()->iconButton()->tooltip('Edit'), DeleteAction::make()->iconButton()->tooltip('Delete')])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
