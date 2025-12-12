<?php

namespace App\Filament\Resources\projects\Resources\QualityControlRecords\Pages;

use App\Filament\Resources\projects\Resources\QualityControlRecords\QualityControlRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewQualityControlRecord extends ViewRecord
{
    protected static string $resource = QualityControlRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
