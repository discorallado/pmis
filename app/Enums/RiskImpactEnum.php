<?php

namespace App\Enums;

enum RiskImpactEnum: string
{
    case Minor = 'minor';
    case Moderate = 'moderate';
    case Severe = 'severe';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Minor => 'Minor impact.',
            self::Moderate => 'Moderate impact.',
            self::Severe => 'Severe impact.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Minor => 'info',
            self::Moderate => 'warning',
            self::Severe => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Minor => 'heroicon-o-information-circle',
            self::Moderate => 'heroicon-o-exclamation-circle',
            self::Severe => 'heroicon-o-fire',
        };
    }
}
