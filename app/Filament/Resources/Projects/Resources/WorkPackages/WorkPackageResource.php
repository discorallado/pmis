<?php

namespace App\Filament\Resources\projects\Resources\WorkPackages;

use App\Filament\Resources\projects\Resources\WorkPackages\Pages\CreateWorkPackage;
use App\Filament\Resources\projects\Resources\WorkPackages\Pages\EditWorkPackage;
use App\Filament\Resources\projects\Resources\WorkPackages\Pages\ViewWorkPackage;
use App\Filament\Resources\projects\Resources\WorkPackages\Schemas\WorkPackageForm;
use App\Filament\Resources\projects\Resources\WorkPackages\Schemas\WorkPackageInfolist;
use App\Filament\Resources\projects\Resources\WorkPackages\Tables\WorkPackagesTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\WorkPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WorkPackageResource extends Resource
{
    protected static ?string $model = WorkPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return WorkPackageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return WorkPackageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkPackagesTable::configure($table);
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
            'create' => CreateWorkPackage::route('/create'),
            'view' => ViewWorkPackage::route('/{record}'),
            'edit' => EditWorkPackage::route('/{record}/edit'),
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
