<?php

namespace App\Filament\Resources\Resources\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('type')
                    ->default(null),
                TextInput::make('role')
                    ->default(null),
                TextInput::make('manager_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('cost_rate')
                    ->numeric()
                    ->default(null),
                TextInput::make('availability')
                    ->numeric()
                    ->default(null),
                Textarea::make('skills')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
