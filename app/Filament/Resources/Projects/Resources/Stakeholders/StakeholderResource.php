<?php

namespace App\Filament\Resources\projects\Resources\Stakeholders;

use App\Filament\Resources\projects\Resources\Stakeholders\Pages\CreateStakeholder;
use App\Filament\Resources\projects\Resources\Stakeholders\Pages\EditStakeholder;
use App\Filament\Resources\projects\Resources\Stakeholders\Pages\ViewStakeholder;
use App\Filament\Resources\projects\Resources\Stakeholders\Schemas\StakeholderForm;
use App\Filament\Resources\projects\Resources\Stakeholders\Schemas\StakeholderInfolist;
use App\Filament\Resources\projects\Resources\Stakeholders\Tables\StakeholdersTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\Stakeholder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StakeholderResource extends Resource
{
    protected static ?string $model = Stakeholder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return StakeholderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StakeholderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StakeholdersTable::configure($table);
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
            'create' => CreateStakeholder::route('/create'),
            'view' => ViewStakeholder::route('/{record}'),
            'edit' => EditStakeholder::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
