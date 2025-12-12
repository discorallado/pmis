<?php

namespace App\Filament\Resources\projects\Resources\ChangeRequests;

use App\Filament\Resources\projects\Resources\ChangeRequests\Pages\CreateChangeRequest;
use App\Filament\Resources\projects\Resources\ChangeRequests\Pages\EditChangeRequest;
use App\Filament\Resources\projects\Resources\ChangeRequests\Pages\ViewChangeRequest;
use App\Filament\Resources\projects\Resources\ChangeRequests\Schemas\ChangeRequestForm;
use App\Filament\Resources\projects\Resources\ChangeRequests\Schemas\ChangeRequestInfolist;
use App\Filament\Resources\projects\Resources\ChangeRequests\Tables\ChangeRequestsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\ChangeRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChangeRequestResource extends Resource
{
    protected static ?string $model = ChangeRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ChangeRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ChangeRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChangeRequestsTable::configure($table);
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
            'create' => CreateChangeRequest::route('/create'),
            'view' => ViewChangeRequest::route('/{record}'),
            'edit' => EditChangeRequest::route('/{record}/edit'),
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
