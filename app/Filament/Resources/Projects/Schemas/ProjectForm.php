<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Basics')->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug($state))),
                TextInput::make('slug')->required()->unique(ignoreRecord: true)->alphaDash(),
                TextInput::make('industry')->required()->helperText('Used for the filter chips, e.g. Education, Non-profit, Healthcare, Finance'),
                TextInput::make('tagline')->required()->maxLength(255),
                TextInput::make('client_name')->helperText('Shown only when the "Show client name" setting is on.'),
                TextInput::make('sort_order')->numeric()->default(0),
                Toggle::make('is_featured')->label('Featured on home page'),
                Toggle::make('is_published')->default(true),
            ]),
            Section::make('Case study')->schema([
                Textarea::make('challenge')->rows(3),
                Textarea::make('solution')->rows(3),
                Repeater::make('features')->simple(TextInput::make('feature')->required())->addActionLabel('Add feature')->reorderable(),
                Repeater::make('modules')->simple(TextInput::make('module')->required())->addActionLabel('Add module')->reorderable(),
                TagsInput::make('stack')->placeholder('Laravel, Vue, MySQL'),
            ]),
            Section::make('Screenshots (use dummy data only)')->schema([
                Repeater::make('images')
                    ->relationship('images')
                    ->orderColumn('sort_order')
                    ->reorderable()
                    ->collapsible()
                    ->columns(2)
                    ->addActionLabel('Add screenshot')
                    ->schema([
                        FileUpload::make('path')->label('Image')->image()->disk('public')->directory('projects')
                            ->visibility('public')->maxSize(4096)->required(),
                        TextInput::make('alt')->label('Alt text')->maxLength(255),
                    ]),
            ]),
        ]);
    }
}
