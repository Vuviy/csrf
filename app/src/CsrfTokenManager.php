<?php

namespace App;

final class CsrfTokenManager
{
    private const TTL = 3600;

    public static function generateToken(): string
    {
        $token = bin2hex(random_bytes(32));

        $_SESSION['csrf'] = [
            'token' => $token,
            'expires_at' => time() + self::TTL
        ];

        setcookie(
            'csrf_token',
            $token,
            [
                'expires'  => time() + self::TTL,
                'path'     => '/',
                'secure'   => true,
                'httponly' => false,
                'samesite' => 'Strict'
            ]
        );

        return $token;
    }

    public static function validate(string $formToken, ?string $cookieToken): bool
    {
        if (!array_key_exists('csrf', $_SESSION)) {
            return false;
        }

        if ($_SESSION['csrf']['expires_at'] < time()) {
            self::clear();
            return false;
        }

        if (!hash_equals($_SESSION['csrf']['token'], $formToken)) {
            return false;
        }

        if (!$cookieToken || !hash_equals($formToken, $cookieToken)) {
            return false;
        }

        return true;
    }

    public static function clear(): void
    {
        unset($_SESSION['csrf']);

        setcookie(
            'csrf_token',
            '',
            [
                'expires'  => time() - 3600,
                'path'     => '/',
                'samesite' => 'Strict'
            ]
        );
    }
}