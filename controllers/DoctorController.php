<?php

class DoctorController
{
    public function index()
    {
        Auth::requireRole('admin');
        $model = new DoctorModel();
        $page = current_page();
        render('admin/doctors', [
            'pageTitle' => 'Doctors',
            'doctors' => $model->getAllPaginated($page),
            'paginator' => new Paginator($model->countAll(), ITEMS_PER_PAGE, $page),
        ]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        Auth::requireRole('admin');
        render('admin/doctor-form', ['pageTitle' => 'Add Doctor', 'doctor' => null, 'specializations' => (new SpecializationModel())->getAll()]);
    }

    public function store()
    {
        Auth::requireRole('admin');
        CSRF::verify();

        try {
            $photo = store_image('photo', 'doctor_photos', MAX_DOCTOR_PHOTO_SIZE);
            $userId = (new UserModel())->create([
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
                'role' => 'doctor',
                'phone' => $_POST['phone'],
                'avatar' => $photo,
                'is_active' => 1,
            ]);
            (new DoctorModel())->create($_POST + ['user_id' => $userId]);
            flash_success('Doctor created.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('doctors');
    }

    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update();
            return;
        }

        Auth::requireRole('admin');
        render('admin/doctor-form', ['pageTitle' => 'Edit Doctor', 'doctor' => (new DoctorModel())->find((int) ($_GET['id'] ?? 0)), 'specializations' => (new SpecializationModel())->getAll()]);
    }

    public function update()
    {
        Auth::requireRole('admin');
        CSRF::verify();

        try {
            $doctor = (new DoctorModel())->find((int) $_POST['id']);
            if (!$doctor) {
                throw new RuntimeException('Doctor not found.');
            }

            $photo = store_image('photo', 'doctor_photos', MAX_DOCTOR_PHOTO_SIZE);
            if ($photo && !empty($doctor['avatar'])) {
                delete_upload('doctor_photos', $doctor['avatar']);
            }
            (new UserModel())->updateDoctorAccount((int) $doctor['user_id'], $_POST + ['avatar' => $photo]);
            (new DoctorModel())->update((int) $_POST['id'], $_POST);
            flash_success('Doctor updated.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('doctors');
    }
}
