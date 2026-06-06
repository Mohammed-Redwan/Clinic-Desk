<?php

class Auth
{
    public static function login(array $user)
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ];
    }

    public static function logout()
    {
        session_unset();
        session_destroy();
        redirect('auth', ['action' => 'login']);
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    public static function id()
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function user()
    {
        return self::currentUser();
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            redirect('auth', ['action' => 'login']);
        }
    }

    public static function requireRole(string ...$roles)
    {
        self::requireLogin();
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            require APP_ROOT . '/views/errors/403.php';
            exit;
        }
    }
}
