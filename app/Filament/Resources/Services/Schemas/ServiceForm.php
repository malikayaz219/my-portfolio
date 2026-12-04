<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug($state))),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)->alphaDash(),
            TextInput::make('icon')->required()->default('code')->helperText('Lucide icon name: code, layout-dashboard, globe, layers, plug, shopping-cart, wrench, server'),
            TextInput::make('sort_order')->numeric()->default(0),
            TextInput::make('summary')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->rows(3)->columnSpanFull(),
            Repeater::make('bullets')->label('What you get')->simple(TextInput::make('bullet')->required())->columnSpanFull(),
            TagsInput::make('stack')->columnSpanFull(),
            Toggle::make('is_published')->default(true),
        ]);
    }
}
