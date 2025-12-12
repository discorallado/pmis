<?php

namespace App\Filament\Resources\Projects\Resources\WorkPackages\Resources\Tasks\Schemas;

use App\Models\Task;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TaskInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_id')
                    ->numeric(),
                TextEntry::make('code')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('priority')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('planned_start_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('planned_end_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('actual_start_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('actual_end_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('planned_effort')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('actual_effort')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('progress')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('assigned_to')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('reviewer_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('dependencies')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('tags')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('metadata')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Task $record): bool => $record->trashed()),
            ]);
    }
}
