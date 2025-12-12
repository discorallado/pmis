<?php

namespace App\Filament\Resources\projects\Resources\Costs\Schemas;

use App\Models\Cost;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('work_package_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('task_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('estimated_cost')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('actual_cost')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('cost_type')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('incurred_date')
                    ->date()
                    ->placeholder('-'),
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
                    ->visible(fn (Cost $record): bool => $record->trashed()),
            ]);
    }
}
