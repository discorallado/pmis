<?php

namespace App\Filament\Resources\projects\Resources\Contracts;

use App\Filament\Resources\projects\Resources\Contracts\Pages\CreateContract;
use App\Filament\Resources\projects\Resources\Contracts\Pages\EditContract;
use App\Filament\Resources\projects\Resources\Contracts\Pages\ViewContract;
use App\Filament\Resources\projects\Resources\Contracts\Schemas\ContractForm;
use App\Filament\Resources\projects\Resources\Contracts\Schemas\ContractInfolist;
use App\Filament\Resources\projects\Resources\Contracts\Tables\ContractsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\Contract;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContractResource extends Resource
{
    protected static ?string $model = Contract::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ContractForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContractInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContractsTable::configure($table);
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
            'create' => CreateContract::route('/create'),
            'view' => ViewContract::route('/{record}'),
            'edit' => EditContract::route('/{record}/edit'),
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
