<?php

namespace App\Filament\Resources\projects\Resources\Risks;

use App\Filament\Resources\projects\Resources\Risks\Pages\CreateRisk;
use App\Filament\Resources\projects\Resources\Risks\Pages\EditRisk;
use App\Filament\Resources\projects\Resources\Risks\Pages\ViewRisk;
use App\Filament\Resources\projects\Resources\Risks\Schemas\RiskForm;
use App\Filament\Resources\projects\Resources\Risks\Schemas\RiskInfolist;
use App\Filament\Resources\projects\Resources\Risks\Tables\RisksTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\Risk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RiskResource extends Resource
{
    protected static ?string $model = Risk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return RiskForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RiskInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RisksTable::configure($table);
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
            'create' => CreateRisk::route('/create'),
            'view' => ViewRisk::route('/{record}'),
            'edit' => EditRisk::route('/{record}/edit'),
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
