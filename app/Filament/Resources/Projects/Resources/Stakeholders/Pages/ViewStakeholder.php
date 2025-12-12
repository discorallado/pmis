<?php

namespace App\Filament\Resources\projects\Resources\Stakeholders\Pages;

use App\Filament\Resources\projects\Resources\Stakeholders\StakeholderResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStakeholder extends ViewRecord
{
    protected static string $resource = StakeholderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
