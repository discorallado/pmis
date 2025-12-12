<?php

namespace App\Filament\Resources\projects\Resources\Stakeholders\Schemas;

use App\Models\Stakeholder;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StakeholderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('role')
                    ->placeholder('-'),
                TextEntry::make('organization')
                    ->placeholder('-'),
                TextEntry::make('phone')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('influence_level')
                    ->placeholder('-'),
                TextEntry::make('interest_level')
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
                    ->visible(fn (Stakeholder $record): bool => $record->trashed()),
            ]);
    }
}
