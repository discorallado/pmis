<?php

namespace App\Filament\Resources\projects\Resources\Contracts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('vendor_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('contract_number')
                    ->default(null),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                TextInput::make('value')
                    ->numeric()
                    ->default(null),
                TextInput::make('currency')
                    ->default(null),
                Textarea::make('scope')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('terms')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('signatory_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('created_by')
                    ->numeric()
                    ->default(null),
                TextInput::make('approved_by')
                    ->numeric()
                    ->default(null),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
