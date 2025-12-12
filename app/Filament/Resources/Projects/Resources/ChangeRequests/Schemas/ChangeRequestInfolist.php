<?php

namespace App\Filament\Resources\projects\Resources\ChangeRequests\Schemas;

use App\Models\ChangeRequest;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ChangeRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('work_package_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('task_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('cr_number')
                    ->placeholder('-'),
                TextEntry::make('title')
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('priority')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('justification')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('impact_analysis')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('alternatives_considered')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('cost_impact')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('schedule_impact_days')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('requested_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('request_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('reviewed_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('review_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('approved_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('approval_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('implemented_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('implementation_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('status')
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
                    ->visible(fn (ChangeRequest $record): bool => $record->trashed()),
            ]);
    }
}
