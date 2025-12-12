<?php

namespace App\Enums;

enum ChangeRequestTypeEnum: string
{
    case Scope = 'scope';
    case Cost = 'cost';
    case Schedule = 'schedule';
    case Quality = 'quality';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Scope => 'Scope change.',
            self::Cost => 'Cost related change.',
            self::Schedule => 'Schedule change.',
            self::Quality => 'Quality change.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Scope => 'info',
            self::Cost => 'warning',
            self::Schedule => 'primary',
            self::Quality => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Scope => 'heroicon-o-arrows-expand',
            self::Cost => 'heroicon-o-currency-dollar',
            self::Schedule => 'heroicon-o-calendar',
            self::Quality => 'heroicon-o-check-badge',
        };
    }
}
