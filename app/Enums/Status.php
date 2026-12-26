<?php

namespace App\Enums;

enum Status: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Jauns',
            self::InProgress => 'Procesā',
            self::Done => 'Pabeigts',
        };
    }
}
