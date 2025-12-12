<?php

namespace App\Filament\Resources\projects\Resources\WorkPackages\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class WorkPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('parent_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('code')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                DatePicker::make('planned_start_date'),
                DatePicker::make('planned_end_date'),
                DatePicker::make('actual_start_date'),
                DatePicker::make('actual_end_date'),
                TextInput::make('planned_effort')
                    ->numeric()
                    ->default(null),
                TextInput::make('actual_effort')
                    ->numeric()
                    ->default(null),
                TextInput::make('budget')
                    ->numeric()
                    ->default(null),
                TextInput::make('actual_cost')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                TextInput::make('progress')
                    ->numeric()
                    ->default(null),
                TextInput::make('status')
                    ->default(null),
                TextInput::make('responsible_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('predecessors')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('successors')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
