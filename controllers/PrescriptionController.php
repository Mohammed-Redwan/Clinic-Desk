<?php

class PrescriptionController
{
    public function index()
    {
        Auth::requireLogin();

        if (Auth::role() === 'admin') {
            $this->adminIndex();
            return;
        }
        if (Auth::role() === 'doctor') {
            $this->doctorIndex();
            return;
        }

        $this->patientIndex();
    }

    public function adminIndex()
    {
        Auth::requireRole('admin');
        render('admin/prescriptions', ['pageTitle' => 'Prescriptions', 'prescriptions' => (new PrescriptionModel())->allPrescriptions()]);
    }

    public function doctorIndex()
    {
        Auth::requireRole('doctor');
        $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
        render('doctor/prescriptions', ['pageTitle' => 'Prescriptions', 'prescriptions' => (new PrescriptionModel())->byDoctor((int) $doctor['id'])]);
    }

    public function patientIndex()
    {
        Auth::requireRole('patient');
        render('patient/prescriptions', ['pageTitle' => 'My Prescriptions', 'prescriptions' => (new PrescriptionModel())->byPatient((int) Auth::id())]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        Auth::requireRole('doctor');
        $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
        render('doctor/prescription-form', ['pageTitle' => 'Add Prescription', 'appointments' => (new PrescriptionModel())->eligibleAppointmentsForDoctor((int) $doctor['id'])]);
    }

    public function store()
    {
        Auth::requireRole('doctor');
        CSRF::verify();

        try {
            $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
            $appointment = (new AppointmentModel())->find((int) $_POST['appointment_id']);
            if (!$appointment || (int) $appointment['doctor_id'] !== (int) $doctor['id'] || $appointment['status'] !== 'completed') {
                throw new RuntimeException('Invalid appointment.');
            }
            if ((new PrescriptionModel())->existsForAppointment((int) $_POST['appointment_id'])) {
                throw new RuntimeException('This appointment already has a prescription.');
            }

            $file = store_prescription('prescription_file', (int) $_POST['appointment_id']);
            (new PrescriptionModel())->create([
                'appointment_id' => $_POST['appointment_id'],
                'diagnosis' => $_POST['diagnosis'] ?? '',
                'medications' => $_POST['medications'] ?? '',
                'notes' => $_POST['notes'] ?? null,
                'file_path' => $file,
            ]);
            flash_success('Prescription saved.');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
        }

        redirect('prescriptions');
    }

    public function download()
    {
        Auth::requireLogin();

        $prescription = (new PrescriptionModel())->find((int) ($_GET['id'] ?? 0));
        if (!$prescription) {
            http_response_code(404);
            exit('File not found.');
        }

        $allowed = Auth::role() === 'admin' || (Auth::role() === 'patient' && (int) $prescription['patient_id'] === (int) Auth::id());
        if (Auth::role() === 'doctor') {
            $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
            $allowed = $allowed || ((int) $prescription['doctor_id'] === (int) $doctor['id']);
        }

        if (!$allowed) {
            http_response_code(403);
            exit('Access denied.');
        }

        $path = APP_ROOT . '/public/uploads/prescriptions/' . basename($prescription['file_path']);
        if (!$prescription['file_path'] || !is_file($path)) {
            http_response_code(404);
            exit('File not found.');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        readfile($path);
        exit;
    }
}
