<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required(),
            TextInput::make('company'),
            Textarea::make('quote')->required()->rows(4)->columnSpanFull(),
            Toggle::make('is_published')->helperText('The testimonials section only appears on the site when at least one is published.'),
        ]);
    }
}
