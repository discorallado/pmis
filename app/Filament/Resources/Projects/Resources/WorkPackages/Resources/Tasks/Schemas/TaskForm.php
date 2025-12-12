<?php

namespace App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Schemas;

use App\Enums\PriorityEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskTypeEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_id')
                    ->required()
                    ->numeric(),
                TextInput::make('code')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(TaskTypeEnum::class)
                    ->default(null),
                Select::make('status')
                    ->options(TaskStatusEnum::class)
                    ->default(null),
                Select::make('priority')
                    ->options(PriorityEnum::class)
                    ->default(null),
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
                TextInput::make('progress')
                    ->numeric()
                    ->default(null),
                TextInput::make('assigned_to')
                    ->numeric()
                    ->default(null),
                TextInput::make('reviewer_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('dependencies')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('tags')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
