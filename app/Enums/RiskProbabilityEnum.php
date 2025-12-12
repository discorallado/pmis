<?php

namespace App\Enums;

enum RiskProbabilityEnum: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Low => 'Low chance of occurring.',
            self::Medium => 'Moderate chance of occurring.',
            self::High => 'High chance of occurring.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Low => 'success',
            self::Medium => 'warning',
            self::High => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Low => 'heroicon-o-check',
            self::Medium => 'heroicon-o-exclamation-circle',
            self::High => 'heroicon-o-bolt',
        };
    }
}
