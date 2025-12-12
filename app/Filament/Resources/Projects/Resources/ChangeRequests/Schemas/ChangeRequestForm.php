<?php

namespace App\Filament\Resources\projects\Resources\ChangeRequests\Schemas;

use App\Enums\ChangeRequestTypeEnum;
use App\Enums\PriorityEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ChangeRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('work_package_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('task_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('cr_number')
                    ->default(null),
                TextInput::make('title')
                    ->default(null),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(ChangeRequestTypeEnum::class)
                    ->default(null),
                Select::make('priority')
                    ->options(PriorityEnum::class)
                    ->default(null),
                Textarea::make('justification')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('impact_analysis')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('alternatives_considered')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('cost_impact')
                    ->numeric()
                    ->default(null),
                TextInput::make('schedule_impact_days')
                    ->numeric()
                    ->default(null),
                TextInput::make('requested_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('request_date'),
                TextInput::make('reviewed_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('review_date'),
                TextInput::make('approved_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('approval_date'),
                TextInput::make('implemented_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('implementation_date'),
                TextInput::make('status')
                    ->default(null),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
