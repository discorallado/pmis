<?php

namespace App\Filament\Resources\projects\Resources\Costs;

use App\Filament\Resources\projects\Resources\Costs\Pages\CreateCost;
use App\Filament\Resources\projects\Resources\Costs\Pages\EditCost;
use App\Filament\Resources\projects\Resources\Costs\Pages\ViewCost;
use App\Filament\Resources\projects\Resources\Costs\Schemas\CostForm;
use App\Filament\Resources\projects\Resources\Costs\Schemas\CostInfolist;
use App\Filament\Resources\projects\Resources\Costs\Tables\CostsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\Cost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CostResource extends Resource
{
    protected static ?string $model = Cost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CostForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CostInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CostsTable::configure($table);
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
            'create' => CreateCost::route('/create'),
            'view' => ViewCost::route('/{record}'),
            'edit' => EditCost::route('/{record}/edit'),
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
