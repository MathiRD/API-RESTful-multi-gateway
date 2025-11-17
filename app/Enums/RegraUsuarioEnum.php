<?php

namespace App\Enums;

enum RegraUsuarioEnum: string
{
    case ADMIN = 'ADMIN';
    case MANAGER = 'MANAGER';
    case FINANCE = 'FINANCE';
    case USER = 'USER';

    public static function todos(): array
    {
        return [
            self::ADMIN->value,
            self::MANAGER->value,
            self::FINANCE->value,
            self::USER->value,
        ];
    }
}