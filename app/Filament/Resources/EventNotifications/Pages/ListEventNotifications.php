<?php

namespace App\Filament\Resources\EventNotifications\Pages;

use App\Filament\Resources\EventNotifications\EventNotificationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventNotifications extends ListRecords
{
    protected static string $resource = EventNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
