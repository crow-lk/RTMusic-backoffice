<?php

namespace App\Filament\Resources\EventNotifications\Schemas;

use App\Models\Event;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventNotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->label('Event')
                    ->options(Event::all()->pluck('event_name', 'id'))
                    ->searchable()
                    ->required(),
                DateTimePicker::make('notification_time')
                    ->required(),
                Textarea::make('message')
                    ->columnSpanFull(),
                Toggle::make('is_sent')
                    ->required(),
            ]);
    }
}
