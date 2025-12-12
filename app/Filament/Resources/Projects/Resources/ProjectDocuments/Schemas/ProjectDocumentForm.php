<?php

namespace App\Filament\Resources\projects\Resources\ProjectDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProjectDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('filename')
                    ->required(),
                TextInput::make('path')
                    ->required(),
                TextInput::make('mime_type')
                    ->default(null),
                TextInput::make('uploaded_by')
                    ->numeric()
                    ->default(null),
                DatePicker::make('uploaded_at'),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
