<?php

namespace App\Enums;

enum RiskSeverityEnum: string
{
    case Low = 'low';
    case Medium = 'medium';
    case Critical = 'critical';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Low => 'Low severity.',
            self::Medium => 'Medium severity.',
            self::Critical => 'Critical severity.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Low => 'success',
            self::Medium => 'warning',
            self::Critical => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Low => 'heroicon-o-check',
            self::Medium => 'heroicon-o-exclamation-triangle',
            self::Critical => 'heroicon-o-fire',
        };
    }
}
