<?php

class ProfileController
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        $this->edit();
    }

    public function edit()
    {
        Auth::requireLogin();
        render('shared/profile', ['pageTitle' => 'Profile', 'user' => (new UserModel())->findById((int) Auth::id())]);
    }

    public function update()
    {
        Auth::requireLogin();
        CSRF::verify();

        try {
            $avatar = store_image('avatar', 'avatars');
            (new UserModel())->updateProfile((int) Auth::id(), $_POST + ['avatar' => $avatar]);
            flash_success('Profile updated.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('profile');
    }
}
