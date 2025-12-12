<?php

namespace App\Filament\Resources\projects\Resources\QualityMetrics\Pages;

use App\Filament\Resources\projects\Resources\QualityMetrics\QualityMetricResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditQualityMetric extends EditRecord
{
    protected static string $resource = QualityMetricResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
