<?php

class DashboardController
{
    public function index()
    {
        Auth::requireLogin();

        if (Auth::role() === 'admin') {
            $this->admin();
            return;
        }
        if (Auth::role() === 'doctor') {
            $this->doctor();
            return;
        }

        $this->patient();
    }

    public function admin()
    {
        Auth::requireRole('admin');
        $reports = new ReportModel();
        render('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'totals' => $reports->totals(),
            'recentAppointments' => $reports->recentAppointments(),
        ]);
    }

    public function doctor()
    {
        Auth::requireRole('doctor');
        $doctor = (new DoctorModel())->findByUserId((int) Auth::id());
        $appointments = new AppointmentModel();
        render('doctor/dashboard', [
            'pageTitle' => 'Doctor Dashboard',
            'doctor' => $doctor,
            'totals' => (new ReportModel())->doctorTotals((int) $doctor['id']),
            'todayAppointments' => $appointments->doctorToday((int) $doctor['id']),
            'upcomingAppointments' => $appointments->doctorUpcoming((int) $doctor['id']),
        ]);
    }

    public function patient()
    {
        Auth::requireRole('patient');
        $appointments = new AppointmentModel();
        render('patient/dashboard', [
            'pageTitle' => 'Patient Dashboard',
            'totals' => (new ReportModel())->patientTotals((int) Auth::id()),
            'activeAppointments' => $appointments->patientActive((int) Auth::id()),
            'nextAppointment' => $appointments->patientNext((int) Auth::id()),
        ]);
    }

    public function redirect()
    {
        $this->index();
    }
}
