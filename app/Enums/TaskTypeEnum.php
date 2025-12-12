<?php

namespace App\Enums;

enum TaskTypeEnum: string
{
    case Development = 'development';
    case Testing = 'testing';
    case Documentation = 'documentation';
    case Review = 'review';
    case Deployment = 'deployment';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function description(): string
    {
        return match ($this) {
            self::Development => 'Software development task.',
            self::Testing => 'Quality and testing task.',
            self::Documentation => 'Documentation task.',
            self::Review => 'Code or process review.',
            self::Deployment => 'Deployment task.',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Development => 'info',
            self::Testing => 'warning',
            self::Documentation => 'gray',
            self::Review => 'primary',
            self::Deployment => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Development => 'heroicon-o-code-bracket',
            self::Testing => 'heroicon-o-beaker',
            self::Documentation => 'heroicon-o-document-text',
            self::Review => 'heroicon-o-eye',
            self::Deployment => 'heroicon-o-rocket-launch',
        };
    }
}
