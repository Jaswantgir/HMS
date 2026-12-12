<?php

namespace App\Support;

final class SecureAccessToken
{
    /**
     * Cryptographically secure, URL-safe access token (64 hex chars).
     */
    public static function generate(): string
    {
        return bin2hex(random_bytes(32));
    }

    public static function isWellFormed(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        return (bool) preg_match('/^[A-Za-z0-9]{32,128}$/', $token);
    }
}
