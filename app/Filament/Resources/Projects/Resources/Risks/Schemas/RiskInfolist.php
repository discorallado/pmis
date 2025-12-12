<?php

namespace App\Filament\Resources\projects\Resources\Risks\Schemas;

use App\Models\Risk;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RiskInfolist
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
                TextEntry::make('code')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('probability')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('impact')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('severity')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('identified_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('risk_owner_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('identified_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('closed_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('mitigation_plan')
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
                    ->visible(fn (Risk $record): bool => $record->trashed()),
            ]);
    }
}
