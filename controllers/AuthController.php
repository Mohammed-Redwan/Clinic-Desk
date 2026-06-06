<?php

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            render('auth/login', ['pageTitle' => 'Login']);
            return;
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash_error('Security token expired. Please try again.');
            redirect('auth', ['action' => 'login']);
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = (new UserModel())->findByEmail($email);

        if (!$user || !$user['is_active'] || !password_verify($password, $user['password'])) {
            flash_error('Invalid credentials.');
            redirect('auth', ['action' => 'login']);
        }

        Auth::login($user);
        redirect('dashboard');
    }

    public function logout()
    {
        Auth::logout();
    }

    public function showLogin()
    {
        $this->login();
    }
}
