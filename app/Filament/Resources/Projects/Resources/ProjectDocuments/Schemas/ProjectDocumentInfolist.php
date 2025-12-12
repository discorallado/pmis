<?php

namespace App\Filament\Resources\projects\Resources\ProjectDocuments\Schemas;

use App\Models\ProjectDocument;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjectDocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('filename'),
                TextEntry::make('path'),
                TextEntry::make('mime_type')
                    ->placeholder('-'),
                TextEntry::make('uploaded_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('uploaded_at')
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
                    ->visible(fn (ProjectDocument $record): bool => $record->trashed()),
            ]);
    }
}
