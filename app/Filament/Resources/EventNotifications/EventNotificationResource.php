<?php

namespace App\Filament\Resources\EventNotifications;

use App\Filament\Resources\EventNotifications\Pages\CreateEventNotification;
use App\Filament\Resources\EventNotifications\Pages\EditEventNotification;
use App\Filament\Resources\EventNotifications\Pages\ListEventNotifications;
use App\Filament\Resources\EventNotifications\Schemas\EventNotificationForm;
use App\Filament\Resources\EventNotifications\Tables\EventNotificationsTable;
use App\Models\EventNotification;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventNotificationResource extends Resource
{
    protected static ?string $model = EventNotification::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Event';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static ?string $recordTitleAttribute = 'message';

    public static function form(Schema $schema): Schema
    {
        return EventNotificationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventNotificationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEventNotifications::route('/'),
            'create' => CreateEventNotification::route('/create'),
            'edit' => EditEventNotification::route('/{record}/edit'),
        ];
    }
}
