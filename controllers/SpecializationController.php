<?php

class SpecializationController
{
    public function index()
    {
        Auth::requireRole('admin');
        render('admin/specializations', ['pageTitle' => 'Specializations', 'specializations' => (new SpecializationModel())->getAll()]);
    }

    public function save()
    {
        Auth::requireRole('admin');
        CSRF::verify();
        (new SpecializationModel())->save(trim($_POST['name']), $_POST['id'] ?? null);
        flash_success('Specialization saved.');
        redirect('specializations');
    }

    public function delete()
    {
        Auth::requireRole('admin');
        CSRF::verify();
        $model = new SpecializationModel();
        $id = (int) ($_POST['id'] ?? 0);
        if (!$model->isSafeToDelete($id)) {
            flash_error('This specialization is used by doctors and cannot be deleted.');
            redirect('specializations');
        }

        $model->delete($id);
        flash_success('Specialization deleted.');
        redirect('specializations');
    }
}
