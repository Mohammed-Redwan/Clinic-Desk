<?php

class PrescriptionModel extends BaseModel
{
    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) VALUES (?, ?, ?, ?, ?)',
            'issss',
            [(int) $data['appointment_id'], $data['diagnosis'], $data['medications'], $data['notes'] ?: null, $data['file_path'] ?? null]
        );

        return $this->db->lastInsertId();
    }

    public function existsForAppointment(int $appointmentId): bool
    {
        return (bool) $this->one('SELECT id FROM prescriptions WHERE appointment_id = ?', 'i', [$appointmentId]);
    }

    public function eligibleAppointmentsForDoctor(int $doctorId): array
    {
        return $this->all(
            'SELECT a.*, a.appt_date AS appointment_date, a.appt_time AS appointment_time, p.name AS patient_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             LEFT JOIN prescriptions pr ON pr.appointment_id = a.id
             WHERE a.doctor_id = ? AND a.status = "completed" AND pr.id IS NULL
             ORDER BY a.appt_date DESC, a.appt_time DESC',
            'i',
            [$doctorId]
        );
    }

    public function find($id)
    {
        return $this->one(
            'SELECT pr.*, a.patient_id, a.doctor_id
             FROM prescriptions pr
             JOIN appointments a ON a.id = pr.appointment_id
             WHERE pr.id = ?',
            'i',
            [(int) $id]
        );
    }

    public function allPrescriptions()
    {
        return $this->all(
            'SELECT pr.*, p.name AS patient_name, u.name AS doctor_name
             FROM prescriptions pr
             JOIN appointments a ON a.id = pr.appointment_id
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = d.user_id
             ORDER BY pr.created_at DESC'
        );
    }

    public function byDoctor($doctorId)
    {
        return $this->all(
            'SELECT pr.*, p.name AS patient_name
             FROM prescriptions pr
             JOIN appointments a ON a.id = pr.appointment_id
             JOIN users p ON p.id = a.patient_id
             WHERE a.doctor_id = ?
             ORDER BY pr.created_at DESC',
            'i',
            [(int) $doctorId]
        );
    }

    public function byPatient($patientId)
    {
        return $this->all(
            'SELECT pr.*, u.name AS doctor_name, a.appt_date AS appointment_date
             FROM prescriptions pr
             JOIN appointments a ON a.id = pr.appointment_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = d.user_id
             WHERE a.patient_id = ? AND a.status = "completed"
             ORDER BY pr.created_at DESC',
            'i',
            [(int) $patientId]
        );
    }

    public function countForPatient(int $patientId): int
    {
        $row = $this->one(
            'SELECT COUNT(*) AS total
             FROM prescriptions pr
             JOIN appointments a ON a.id = pr.appointment_id
             WHERE a.patient_id = ?
             ',
            'i',
            [$patientId]
        );
        return (int) $row['total'];
    }
}
