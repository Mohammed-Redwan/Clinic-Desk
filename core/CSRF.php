<?php

class CSRF
{
    public static function generateToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validateToken(string $token): bool
    {
        if (empty($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::generateToken()) . '">';
    }

    public static function verify()
    {
        if (!self::validateToken($_POST['csrf_token'] ?? '')) {
            flash_error('Security token expired. Please try again.');
            redirect($_GET['page'] ?? 'dashboard');
        }
    }
}
