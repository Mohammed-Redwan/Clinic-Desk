<?php

class AppointmentController
{
    public function index()
    {
        Auth::requireLogin();

        if (Auth::role() === 'admin') {
            $this->adminIndex();
            return;
        }
        if (Auth::role() === 'doctor') {
            $this->doctorSchedule();
            return;
        }

        $this->patientHistory();
    }

    public function adminIndex()
    {
        Auth::requireRole('admin');
        $model = new AppointmentModel();
        $page = current_page();
        render('admin/appointments', [
            'pageTitle' => 'Appointments',
            'appointments' => $model->allFiltered($_GET, $page),
            'doctors' => (new DoctorModel())->getAll(),
            'paginator' => new Paginator($model->countFiltered($_GET), ITEMS_PER_PAGE, $page),
        ]);
    }

    public function adminStatus()
    {
        Auth::requireRole('admin');
        CSRF::verify();
        (new AppointmentModel())->updateStatus((int) $_POST['id'], $_POST['status'] ?? '');
        flash_success('Appointment status updated.');
        redirect('appointments', ['action' => 'adminIndex']);
    }

    public function doctorSchedule()
    {
        Auth::requireRole('doctor');
        $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
        $model = new AppointmentModel();
        $page = current_page();
        $filters = $_GET;
        render('doctor/schedule', [
            'pageTitle' => 'My Schedule',
            'todayAppointments' => $model->doctorToday((int) $doctor['id']),
            'appointments' => $model->doctorAppointments((int) $doctor['id'], $filters, $page),
            'paginator' => new Paginator($model->countFiltered(array_merge($filters, ['doctor_id' => $doctor['id']])), ITEMS_PER_PAGE, $page),
        ]);
    }

    public function doctorStatus()
    {
        Auth::requireRole('doctor');
        CSRF::verify();

        $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
        $appointment = (new AppointmentModel())->find((int) $_POST['id']);
        if (!$appointment || (int) $appointment['doctor_id'] !== (int) $doctor['id']) {
            flash_error('Appointment not found.');
            redirect('appointments', ['action' => 'doctorSchedule']);
        }

        $status = $_POST['status'] ?? '';
        $allowed = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array($status, $allowed[$appointment['status']] ?? [], true)) {
            flash_error('This status change is not allowed.');
            redirect('appointments', ['action' => 'doctorSchedule']);
        }

        (new AppointmentModel())->updateStatus((int) $_POST['id'], $status, (int) $doctor['id']);
        (new AppointmentModel())->updateNotes((int) $_POST['id'], $_POST['doctor_notes'] ?? null, (int) $doctor['id']);
        flash_success('Appointment status updated.');
        redirect('appointments', ['action' => 'doctorSchedule']);
    }

    public function bookForm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->book();
            return;
        }

        Auth::requireRole('patient');
        render('patient/book-appointment', [
            'pageTitle' => 'Book Appointment',
            'doctors' => (new DoctorModel())->getAll(),
            'slots' => appointment_time_slots(),
        ]);
    }

    public function book()
    {
        Auth::requireRole('patient');
        CSRF::verify();

        $date = $_POST['appt_date'] ?? $_POST['appointment_date'] ?? '';
        $time = $_POST['appt_time'] ?? $_POST['appointment_time'] ?? '';
        $doctor = (new DoctorModel())->find((int) ($_POST['doctor_id'] ?? 0));

        try {
            if (!$doctor) {
                throw new RuntimeException('Please choose a valid doctor.');
            }
            if ($date < date('Y-m-d')) {
                throw new RuntimeException('Appointment date cannot be in the past.');
            }
            if (!in_array(substr($time, 0, 5), appointment_time_slots(), true)) {
                throw new RuntimeException('Please choose one of the available time slots.');
            }
            if (!is_doctor_available_on($doctor, $date)) {
                throw new RuntimeException('The selected doctor is not available on that day.');
            }

            $data = [
                'doctor_id' => $_POST['doctor_id'],
                'patient_id' => Auth::id(),
                'appt_date' => $date,
                'appt_time' => $time,
                'reason' => $_POST['reason'] ?? null,
            ];

            $model = new AppointmentModel();
            if ($model->hasConflict($data['doctor_id'], $data['appt_date'], $data['appt_time'])) {
                throw new RuntimeException('This slot is already booked, please choose another time.');
            }

            $model->create($data);
            flash_success('Appointment booked and waiting for confirmation.');
            redirect('appointments');
        } catch (Throwable $e) {
            flash_error($e->getMessage());
            redirect('appointments', ['action' => 'bookForm']);
        }
    }

    public function patientHistory()
    {
        Auth::requireRole('patient');
        $model = new AppointmentModel();
        $page = current_page();
        $filters = $_GET + ['patient_id' => Auth::id()];
        render('patient/appointment-history', [
            'pageTitle' => 'Appointment History',
            'appointments' => $model->patientAppointments((int) Auth::id(), $_GET, $page),
            'paginator' => new Paginator($model->countFiltered($filters), ITEMS_PER_PAGE, $page),
        ]);
    }

    public function patientCancel()
    {
        Auth::requireRole('patient');
        CSRF::verify();

        $appointment = (new AppointmentModel())->find((int) $_POST['id']);
        if (!$appointment || (int) $appointment['patient_id'] !== (int) Auth::id() || $appointment['status'] !== 'pending') {
            flash_error('Only pending appointments can be cancelled.');
            redirect('appointments', ['action' => 'patientHistory']);
        }

        (new AppointmentModel())->updateStatus((int) $_POST['id'], 'cancelled');
        flash_success('Appointment cancelled.');
        redirect('appointments', ['action' => 'patientHistory']);
    }
}
