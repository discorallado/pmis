<?php

namespace App\Filament\Resources\projects\Resources\WorkPackages\Pages;

use App\Filament\Resources\projects\Resources\WorkPackages\WorkPackageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWorkPackage extends ViewRecord
{
    protected static string $resource = WorkPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
