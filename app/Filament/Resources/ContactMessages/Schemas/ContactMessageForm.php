<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('phone')->disabled(),
            TextInput::make('company')->disabled(),
            TextInput::make('service')->disabled(),
            TextInput::make('budget')->disabled(),
            Textarea::make('message')->disabled()->rows(8)->columnSpanFull(),
            DateTimePicker::make('read_at'),
            DateTimePicker::make('replied_at'),
            TextInput::make('ip')->disabled(),
            TextInput::make('user_agent')->disabled(),
        ]);
    }
}
