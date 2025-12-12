<?php

namespace App\Enums;

enum PriorityEnum: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Baja',
            self::MEDIUM => 'Media',
            self::HIGH => 'Alta',
            self::CRITICAL => 'Crítica',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::LOW => 'Impacto bajo en el negocio',
            self::MEDIUM => 'Impacto moderado',
            self::HIGH => 'Impacto alto en objetivos',
            self::CRITICAL => 'Impacto crítico inmediato',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'gray',
            self::MEDIUM => 'info',
            self::HIGH => 'warning',
            self::CRITICAL => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::LOW => 'heroicon-o-battery-0',
            self::MEDIUM => 'heroicon-o-battery-50',
            self::HIGH => 'heroicon-o-battery-100',
            self::CRITICAL => 'heroicon-o-bolt',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }

    public static function colors(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->color()])
            ->toArray();
    }

    public static function icons(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->icon()])
            ->toArray();
    }
}
