<?php

namespace App\Enums;

enum ProjectStatusEnum: string
{
    case Planned = 'planned';
    case Active = 'active';
    case Paused = 'paused';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Planificado',
            self::Active => 'Activo',
            self::Paused => 'En pausa',
            self::Completed => 'Terminado',
            self::Cancelled => 'Cancelado',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Planned => 'El proyecto está definido pero aún no iniciado.',
            self::Active => 'Proyecto actualmente en ejecución.',
            self::Paused => 'El proyecto está temporalmente en suspenso.',
            self::Completed => 'Project has been successfully completed.',
            self::Cancelled => 'Project has been cancelled.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Planned => 'gray',
            self::Active => 'success',
            self::Paused => 'warning',
            self::Completed => 'info',
            self::Cancelled => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Planned => 'heroicon-o-clock',
            self::Active => 'heroicon-o-play',
            self::Paused => 'heroicon-o-pause',
            self::Completed => 'heroicon-o-check-circle',
            self::Cancelled => 'heroicon-o-x-circle',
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
