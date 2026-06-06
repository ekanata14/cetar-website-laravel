<?php

namespace App\Enums;

enum QuizSubTest: string
{
    case Twk = 'twk';
    case Tiu = 'tiu';
    case Tkp = 'tkp';

    public function label(): string
    {
        return match ($this) {
            self::Twk => 'TWK',
            self::Tiu => 'TIU',
            self::Tkp => 'TKP',
        };
    }
}
