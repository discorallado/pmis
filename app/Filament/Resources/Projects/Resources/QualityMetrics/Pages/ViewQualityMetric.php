<?php

namespace App\Filament\Resources\projects\Resources\QualityMetrics\Pages;

use App\Filament\Resources\projects\Resources\QualityMetrics\QualityMetricResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewQualityMetric extends ViewRecord
{
    protected static string $resource = QualityMetricResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
