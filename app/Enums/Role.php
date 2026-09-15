<?php

namespace App\Enums;

class Role
{
    const EMPLOYE     = 'Employé';
    const TECHNICIEN  = 'Technicien';
    const ADMIN       = 'Administrateur';

    /**
     * All role values (maps directly to DB enum values).
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::EMPLOYE,
            self::TECHNICIEN,
            self::ADMIN,
        ];
    }
}
