<?php

namespace App\Filament\Resources\projects\Resources\QualityControlRecords\Schemas;

use App\Models\QualityControlRecord;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class QualityControlRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('quality_metric_id')
                    ->numeric(),
                TextEntry::make('measured_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('corrected_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('measured_at')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('measured_value')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('observations')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('corrective_action_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('corrective_action_date')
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
                    ->visible(fn (QualityControlRecord $record): bool => $record->trashed()),
            ]);
    }
}
