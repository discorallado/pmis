<?php

namespace App\Filament\Resources\projects\Resources\Communications;

use App\Filament\Resources\projects\Resources\Communications\Pages\CreateCommunication;
use App\Filament\Resources\projects\Resources\Communications\Pages\EditCommunication;
use App\Filament\Resources\projects\Resources\Communications\Pages\ViewCommunication;
use App\Filament\Resources\projects\Resources\Communications\Schemas\CommunicationForm;
use App\Filament\Resources\projects\Resources\Communications\Schemas\CommunicationInfolist;
use App\Filament\Resources\projects\Resources\Communications\Tables\CommunicationsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\Communication;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommunicationResource extends Resource
{
    protected static ?string $model = Communication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CommunicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommunicationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommunicationsTable::configure($table);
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
            'create' => CreateCommunication::route('/create'),
            'view' => ViewCommunication::route('/{record}'),
            'edit' => EditCommunication::route('/{record}/edit'),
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
