<?php

namespace App\Enum;

enum UserRole : string
{
    case Customer = 'customer';
    case Employee = 'employee';
    case Admin = 'admin';

    public function label() : string
    {
        return match ($this) {
            self::Customer => 'Customer',
            self::Employee => 'Employee',
            self::Admin => 'Administrator',
        };
    }
}