<?php

namespace App\Filament\Resources\projects\Resources\QualityControlRecords\Pages;

use App\Filament\Resources\projects\Resources\QualityControlRecords\QualityControlRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditQualityControlRecord extends EditRecord
{
    protected static string $resource = QualityControlRecordResource::class;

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
