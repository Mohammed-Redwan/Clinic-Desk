<?php

class UserController
{
    public function index()
    {
        Auth::requireRole('admin');
        $model = new UserModel();
        $page = current_page();
        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');
        render('admin/users', [
            'pageTitle' => 'Users',
            'users' => $model->searchPaginated($page, $search, $role),
            'paginator' => new Paginator($model->countFiltered($search, $role), ITEMS_PER_PAGE, $page),
        ]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        Auth::requireRole('admin');
        render('admin/user-form', ['pageTitle' => 'Add User', 'user' => null]);
    }

    public function store()
    {
        Auth::requireRole('admin');
        CSRF::verify();

        try {
            $data = $_POST;
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
            (new UserModel())->create($data);
            flash_success('User created.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('users');
    }

    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        Auth::requireRole('admin');
        render('admin/user-form', ['pageTitle' => 'Edit User', 'user' => (new UserModel())->findById((int) ($_GET['id'] ?? 0))]);
    }

    public function update()
    {
        Auth::requireRole('admin');
        CSRF::verify();

        try {
            (new UserModel())->updateUser((int) $_POST['id'], $_POST);
            flash_success('User updated.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('users');
    }

    public function toggle()
    {
        Auth::requireRole('admin');
        CSRF::verify();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) Auth::id()) {
            flash_error('You cannot deactivate your own account.');
            redirect('users');
        }

        (new UserModel())->toggleActive($id);
        flash_success('Account status updated.');
        redirect('users');
    }
}
