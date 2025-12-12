<?php

namespace App\Filament\Resources\projects\Resources\QualityMetrics;

use App\Filament\Resources\projects\Resources\QualityMetrics\Pages\CreateQualityMetric;
use App\Filament\Resources\projects\Resources\QualityMetrics\Pages\EditQualityMetric;
use App\Filament\Resources\projects\Resources\QualityMetrics\Pages\ViewQualityMetric;
use App\Filament\Resources\projects\Resources\QualityMetrics\Schemas\QualityMetricForm;
use App\Filament\Resources\projects\Resources\QualityMetrics\Schemas\QualityMetricInfolist;
use App\Filament\Resources\projects\Resources\QualityMetrics\Tables\QualityMetricsTable;
use App\Filament\Resources\projects\projectResource;
use App\Models\QualityMetric;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QualityMetricResource extends Resource
{
    protected static ?string $model = QualityMetric::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = projectResource::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return QualityMetricForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return QualityMetricInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QualityMetricsTable::configure($table);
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
            'create' => CreateQualityMetric::route('/create'),
            'view' => ViewQualityMetric::route('/{record}'),
            'edit' => EditQualityMetric::route('/{record}/edit'),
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
