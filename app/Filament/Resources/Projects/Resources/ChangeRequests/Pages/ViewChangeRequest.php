<?php

namespace App\Filament\Resources\projects\Resources\ChangeRequests\Pages;

use App\Filament\Resources\projects\Resources\ChangeRequests\ChangeRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewChangeRequest extends ViewRecord
{
    protected static string $resource = ChangeRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
