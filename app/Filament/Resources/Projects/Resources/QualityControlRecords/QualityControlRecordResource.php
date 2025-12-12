<?php

namespace App\Filament\Resources\projects\Resources\QualityControlRecords;

use App\Filament\Resources\projects\Resources\QualityControlRecords\Pages\CreateQualityControlRecord;
use App\Filament\Resources\projects\Resources\QualityControlRecords\Pages\EditQualityControlRecord;
use App\Filament\Resources\projects\Resources\QualityControlRecords\Pages\ViewQualityControlRecord;
use App\Filament\Resources\projects\Resources\QualityControlRecords\Schemas\QualityControlRecordForm;
use App\Filament\Resources\projects\Resources\QualityControlRecords\Schemas\QualityControlRecordInfolist;
use App\Filament\Resources\projects\Resources\QualityControlRecords\Tables\QualityControlRecordsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\QualityControlRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QualityControlRecordResource extends Resource
{
    protected static ?string $model = QualityControlRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return QualityControlRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return QualityControlRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QualityControlRecordsTable::configure($table);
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
            'create' => CreateQualityControlRecord::route('/create'),
            'view' => ViewQualityControlRecord::route('/{record}'),
            'edit' => EditQualityControlRecord::route('/{record}/edit'),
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
