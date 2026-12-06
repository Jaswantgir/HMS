<?php

namespace App\Helpers;

use App\Models\SystemSetting;
use App\Models\User;

class HmsHelper
{
    public static function setting(string $key, mixed $default = null): mixed
    {
        return SystemSetting::getValue($key, $default);
    }

    public static function hospitalName(): string
    {
        return (string) self::setting('hospital_name', 'ShifaCore Hospital');
    }

    /**
     * @return list<string>
     */
    public static function staffRoles(): array
    {
        return User::STAFF_ROLES;
    }

    /**
     * @return list<string>
     */
    public static function allRoles(): array
    {
        return array_merge(User::STAFF_ROLES, [User::ROLE_PATIENT]);
    }

    public static function formatPatientName(?string $firstName, ?string $lastName): string
    {
        return trim(($firstName ?? '').' '.($lastName ?? ''));
    }
}
