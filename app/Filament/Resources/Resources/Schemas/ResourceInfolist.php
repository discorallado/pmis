<?php

namespace App\Filament\Resources\Resources\Schemas;

use App\Models\Resource;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ResourceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->placeholder('-'),
                TextEntry::make('role')
                    ->placeholder('-'),
                TextEntry::make('manager_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('cost_rate')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('availability')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('skills')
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
                    ->visible(fn (Resource $record): bool => $record->trashed()),
            ]);
    }
}
