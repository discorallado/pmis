<?php

namespace App\Enums;

enum CostTypeEnum: string
{
    case Labor = 'labor';
    case Material = 'material';
    case Software = 'software';
    case Service = 'service';
    case Other = 'other';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Labor => 'Human resources cost.',
            self::Material => 'Physical material cost.',
            self::Software => 'Software licenses and subscriptions.',
            self::Service => 'External services.',
            self::Other => 'Other unspecified cost.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Labor => 'info',
            self::Material => 'success',
            self::Software => 'primary',
            self::Service => 'warning',
            self::Other => 'gray',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Labor => 'heroicon-o-user-group',
            self::Material => 'heroicon-o-cube',
            self::Software => 'heroicon-o-computer-desktop',
            self::Service => 'heroicon-o-briefcase',
            self::Other => 'heroicon-o-ellipsis-horizontal-circle',
        };
    }
}
