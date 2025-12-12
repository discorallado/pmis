<?php

namespace App\Enums;

enum CommunicationMediumEnum: string
{
    case Email = 'email';
    case Meeting = 'meeting';
    case Phone = 'phone';
    case Chat = 'chat';
    case System = 'system';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Email => 'Email communication.',
            self::Meeting => 'Meeting discussion.',
            self::Phone => 'Phone call.',
            self::Chat => 'Instant messaging.',
            self::System => 'System generated message.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Email => 'info',
            self::Meeting => 'success',
            self::Phone => 'warning',
            self::Chat => 'primary',
            self::System => 'gray',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Email => 'heroicon-o-envelope',
            self::Meeting => 'heroicon-o-users',
            self::Phone => 'heroicon-o-phone',
            self::Chat => 'heroicon-o-chat-bubble-left-right',
            self::System => 'heroicon-o-cpu-chip',
        };
    }
}
