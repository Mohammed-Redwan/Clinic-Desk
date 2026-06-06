<?php

class ReportController
{
    public function index()
    {
        $this->appointments();
    }

    public function appointments()
    {
        Auth::requireRole('admin');
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        $appointments = [];
        $summary = [];

        if ($from !== '' || $to !== '') {
            if ($from === '' || $to === '' || $from > $to) {
                flash_error('Please choose a valid start and end date.');
                redirect('reports', ['action' => 'appointments']);
            }

            $appointments = (new AppointmentModel())->allFiltered($_GET);
            $summary = (new ReportModel())->statusSummary($appointments);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportCsv($appointments);
            }
        }

        render('admin/reports', [
            'pageTitle' => 'Reports',
            'appointments' => $appointments,
            'doctors' => (new DoctorModel())->getAll(),
            'summary' => $summary,
        ]);
    }

    private function exportCsv(array $appointments): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="appointments_report.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Patient Name', 'Doctor Name', 'Specialization', 'Date', 'Time', 'Status', 'Reason']);
        foreach ($appointments as $appointment) {
            fputcsv($out, [
                $appointment['patient_name'],
                $appointment['doctor_name'],
                $appointment['specialization'],
                $appointment['appointment_date'],
                substr($appointment['appointment_time'], 0, 5),
                $appointment['status'],
                $appointment['reason'],
            ]);
        }
        fclose($out);
        exit;
    }
}
