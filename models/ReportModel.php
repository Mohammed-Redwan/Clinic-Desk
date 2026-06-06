<?php

class ReportModel extends BaseModel
{
    public function totals(): array
    {
        return [
            'roles' => $this->all('SELECT role, COUNT(*) AS total FROM users GROUP BY role'),
            'appointments_today' => (int) $this->one('SELECT COUNT(*) total FROM appointments WHERE appt_date = CURDATE()')['total'],
            'week_statuses' => $this->all('SELECT status, COUNT(*) AS total FROM appointments WHERE YEARWEEK(appt_date, 1) = YEARWEEK(CURDATE(), 1) GROUP BY status'),
            'prescriptions' => (int) $this->one('SELECT COUNT(*) total FROM prescriptions')['total'],
        ];
    }

    public function recentAppointments(): array
    {
        return $this->all(
            'SELECT a.*, a.appt_date AS appointment_date, a.appt_time AS appointment_time,
                    p.name AS patient_name, u.name AS doctor_name, s.name AS specialization
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             ORDER BY a.created_at DESC LIMIT 5'
        );
    }

    public function doctorTotals($doctorId): array
    {
        return [
            'month' => (int) $this->one('SELECT COUNT(*) total FROM appointments WHERE doctor_id = ? AND YEAR(appt_date) = YEAR(CURDATE()) AND MONTH(appt_date) = MONTH(CURDATE())', 'i', [(int) $doctorId])['total'],
            'pending' => (int) $this->one("SELECT COUNT(*) total FROM appointments WHERE doctor_id = ? AND status = 'pending'", 'i', [(int) $doctorId])['total'],
            'completed' => (int) $this->one("SELECT COUNT(*) total FROM appointments WHERE doctor_id = ? AND status = 'completed'", 'i', [(int) $doctorId])['total'],
        ];
    }

    public function patientTotals($patientId): array
    {
        return [
            'active' => (int) $this->one("SELECT COUNT(*) total FROM appointments WHERE patient_id = ? AND status IN ('pending','confirmed')", 'i', [(int) $patientId])['total'],
            'completed' => (int) $this->one("SELECT COUNT(*) total FROM appointments WHERE patient_id = ? AND status = 'completed'", 'i', [(int) $patientId])['total'],
            'prescriptions' => (int) $this->one('SELECT COUNT(*) total FROM prescriptions pr JOIN appointments a ON a.id = pr.appointment_id WHERE a.patient_id = ?', 'i', [(int) $patientId])['total'],
        ];
    }

    public function statusSummary(array $appointments): array
    {
        $summary = [];
        foreach ($appointments as $appointment) {
            $status = $appointment['status'];
            $summary[$status] = ($summary[$status] ?? 0) + 1;
        }

        return $summary;
    }
}
