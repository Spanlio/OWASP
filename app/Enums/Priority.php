<?php

namespace App\Enums;

enum Priority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Zema',
            self::Medium => 'Vidēja',
            self::High => 'Augsta',
        };
    }
}
