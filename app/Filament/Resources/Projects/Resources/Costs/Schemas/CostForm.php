<?php

namespace App\Filament\Resources\projects\Resources\Costs\Schemas;

use App\Enums\CostTypeEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CostForm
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
                TextInput::make('estimated_cost')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                TextInput::make('actual_cost')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                Select::make('cost_type')
                    ->options(CostTypeEnum::class)
                    ->default(null),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                DatePicker::make('incurred_date'),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
