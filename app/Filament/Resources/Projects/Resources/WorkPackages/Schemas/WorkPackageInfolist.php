<?php

namespace App\Filament\Resources\projects\Resources\WorkPackages\Schemas;

use App\Models\WorkPackage;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class WorkPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('parent_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('code')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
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
                TextEntry::make('budget')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('actual_cost')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('progress')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->placeholder('-'),
                TextEntry::make('responsible_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('predecessors')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('successors')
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
                    ->visible(fn (WorkPackage $record): bool => $record->trashed()),
            ]);
    }
}
