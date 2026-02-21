<?php

namespace App\Filament\Resources\EventNotifications\Pages;

use App\Filament\Resources\EventNotifications\EventNotificationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventNotification extends EditRecord
{
    protected static string $resource = EventNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
