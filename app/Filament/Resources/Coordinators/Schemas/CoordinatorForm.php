<?php

namespace App\Filament\Resources\Coordinators\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CoordinatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
            ]);
    }
}
