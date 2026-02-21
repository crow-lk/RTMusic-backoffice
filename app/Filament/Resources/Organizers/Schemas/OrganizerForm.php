<?php

namespace App\Filament\Resources\Organizers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrganizerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('contact_number'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
            ]);
    }
}
