<?php

namespace App\Filament\Resources\projects\Resources\Contracts\Pages;

use App\Filament\Resources\projects\Resources\Contracts\ContractResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContract extends CreateRecord
{
    protected static string $resource = ContractResource::class;
}
