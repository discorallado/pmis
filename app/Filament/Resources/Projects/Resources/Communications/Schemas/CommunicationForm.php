<?php

namespace App\Filament\Resources\projects\Resources\Communications\Schemas;

use App\Enums\CommunicationMediumEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommunicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sender_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('recipient_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('subject')
                    ->default(null),
                Textarea::make('message')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('medium')
                    ->options(CommunicationMediumEnum::class)
                    ->default(null),
                DateTimePicker::make('sent_at'),
                Textarea::make('attachments')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('metadata')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
