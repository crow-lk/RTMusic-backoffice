<?php

namespace App\Filament\Resources\Coordinators;

use App\Filament\Resources\Coordinators\Pages\CreateCoordinator;
use App\Filament\Resources\Coordinators\Pages\EditCoordinator;
use App\Filament\Resources\Coordinators\Pages\ListCoordinators;
use App\Filament\Resources\Coordinators\Schemas\CoordinatorForm;
use App\Filament\Resources\Coordinators\Tables\CoordinatorsTable;
use App\Models\Coordinator;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CoordinatorResource extends Resource
{
    protected static ?string $model = Coordinator::class;

    protected static string|\UnitEnum|null $navigationGroup = 'People';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CoordinatorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoordinatorsTable::configure($table);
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
            'index' => ListCoordinators::route('/'),
            'create' => CreateCoordinator::route('/create'),
            'edit' => EditCoordinator::route('/{record}/edit'),
        ];
    }
}
