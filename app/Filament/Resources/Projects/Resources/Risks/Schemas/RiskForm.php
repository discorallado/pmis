<?php

namespace App\Filament\Resources\projects\Resources\Risks\Schemas;

use App\Enums\RiskImpactEnum;
use App\Enums\RiskProbabilityEnum;
use App\Enums\RiskSeverityEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RiskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('work_package_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('task_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('code')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('probability')
                    ->options(RiskProbabilityEnum::class)
                    ->default(null),
                Select::make('impact')
                    ->options(RiskImpactEnum::class)
                    ->default(null),
                Select::make('severity')
                    ->options(RiskSeverityEnum::class)
                    ->default(null),
                TextInput::make('identified_by')
                    ->numeric()
                    ->default(null),
                TextInput::make('risk_owner_id')
                    ->numeric()
                    ->default(null),
                DatePicker::make('identified_date'),
                DatePicker::make('closed_date'),
                Textarea::make('mitigation_plan')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
