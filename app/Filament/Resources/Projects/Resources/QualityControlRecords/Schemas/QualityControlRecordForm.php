<?php

namespace App\Filament\Resources\projects\Resources\QualityControlRecords\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class QualityControlRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('quality_metric_id')
                    ->required()
                    ->numeric(),
                TextInput::make('measured_by')
                    ->numeric()
                    ->default(null),
                TextInput::make('corrected_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('measured_at'),
                TextInput::make('measured_value')
                    ->numeric()
                    ->default(null),
                Textarea::make('observations')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('corrective_action_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('corrective_action_date'),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
