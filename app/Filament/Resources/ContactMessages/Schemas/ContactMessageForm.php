<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Sender')->schema([
                TextInput::make('name')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('email')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('phone')
                    ->label('Phone')
                    ->disabled()
                    ->dehydrated(false),
            ])->columns(3),

            Section::make('Message')->schema([
                Select::make('subject')
                    ->options(ContactMessage::subjectOptions())
                    ->disabled()
                    ->dehydrated(false)
                    ->native(false),
                Textarea::make('message')
                    ->rows(8)
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
            ]),

            Section::make('Details')->schema([
                TextInput::make('locale')
                    ->label('Language')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('ip_address')
                    ->label('IP address')
                    ->disabled()
                    ->dehydrated(false),
                DateTimePicker::make('created_at')
                    ->label('Received at')
                    ->disabled()
                    ->dehydrated(false),
                DateTimePicker::make('read_at')
                    ->label('Read at')
                    ->nullable(),
            ])->columns(2),
        ]);
    }
}
