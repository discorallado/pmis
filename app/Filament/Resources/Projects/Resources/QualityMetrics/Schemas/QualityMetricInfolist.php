<?php

namespace App\Filament\Resources\projects\Resources\QualityMetrics\Schemas;

use App\Models\QualityMetric;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class QualityMetricInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-'),
                TextEntry::make('unit')
                    ->placeholder('-'),
                TextEntry::make('target_value')
                    ->numeric()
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
                    ->visible(fn (QualityMetric $record): bool => $record->trashed()),
            ]);
    }
}
