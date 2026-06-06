<?php

class AppointmentModel extends BaseModel
{
    public function hasConflict($doctorId, $date, $time): bool
    {
        return (bool) $this->one(
            'SELECT id FROM appointments WHERE doctor_id = ? AND appt_date = ? AND appt_time = ? AND status <> "cancelled"',
            'iss',
            [(int) $doctorId, $date, $time]
        );
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, reason) VALUES (?, ?, ?, ?, ?)',
            'iisss',
            [(int) $data['patient_id'], (int) $data['doctor_id'], $data['appt_date'], $data['appt_time'], $data['reason'] ?: null]
        );

        return $this->db->lastInsertId();
    }

    public function allFiltered(array $filters = [], ?int $page = null, int $perPage = ITEMS_PER_PAGE): array
    {
        [$where, $types, $params] = $this->appointmentFilterSql($filters);
        $sql = $this->appointmentSelectSql() . $where . ' ORDER BY a.appt_date DESC, a.appt_time DESC';

        if ($page !== null) {
            $paginator = new Paginator($this->countFiltered($filters), $perPage, $page);
            $sql .= ' LIMIT ? OFFSET ?';
            $types .= 'ii';
            $params[] = $perPage;
            $params[] = $paginator->offset();
        }

        return $this->all($sql, $types, $params);
    }

    public function countFiltered(array $filters = []): int
    {
        [$where, $types, $params] = $this->appointmentFilterSql($filters);
        $row = $this->one(
            'SELECT COUNT(*) AS total
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id' . $where,
            $types,
            $params
        );
        return (int) $row['total'];
    }

    public function doctorAppointments($doctorId, array $filters = [], ?int $page = null): array
    {
        $filters['doctor_id'] = $doctorId;
        return $this->allFiltered($filters, $page);
    }

    public function doctorToday($doctorId): array
    {
        return $this->allFiltered(['doctor_id' => $doctorId, 'from' => date('Y-m-d'), 'to' => date('Y-m-d')]);
    }

    public function doctorUpcoming($doctorId): array
    {
        return $this->all(
            $this->appointmentSelectSql() .
            ' WHERE a.doctor_id = ? AND a.appt_date >= CURDATE() AND a.status <> "cancelled"
              ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT 5',
            'i',
            [(int) $doctorId]
        );
    }

    public function patientAppointments($patientId, array $filters = [], ?int $page = null): array
    {
        $filters['patient_id'] = $patientId;
        return $this->allFiltered($filters, $page);
    }

    public function patientActive($patientId): array
    {
        return $this->allFiltered(['patient_id' => $patientId, 'active' => true]);
    }

    public function patientNext($patientId): ?array
    {
        return $this->one(
            $this->appointmentSelectSql() .
            ' WHERE a.patient_id = ? AND a.appt_date >= CURDATE() AND a.status IN ("pending","confirmed")
              ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT 1',
            'i',
            [(int) $patientId]
        );
    }

    public function find($id)
    {
        return $this->one($this->appointmentSelectSql() . ' WHERE a.id = ?', 'i', [(int) $id]);
    }

    public function updateStatus($id, $status, $doctorId = null): bool
    {
        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            return false;
        }

        if ($doctorId) {
            $this->execute('UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ?', 'sii', [$status, (int) $id, (int) $doctorId]);
            return true;
        }

        $this->execute('UPDATE appointments SET status = ? WHERE id = ?', 'si', [$status, (int) $id]);
        return true;
    }

    public function updateNotes($id, $notes, $doctorId): bool
    {
        $this->execute('UPDATE appointments SET doctor_notes = ? WHERE id = ? AND doctor_id = ?', 'sii', [$notes ?: null, (int) $id, (int) $doctorId]);
        return true;
    }

    private function appointmentSelectSql(): string
    {
        return 'SELECT a.*, a.appt_date AS appointment_date, a.appt_time AS appointment_time,
                       p.name AS patient_name, u.name AS doctor_name, s.name AS specialization,
                       pr.id AS prescription_id
                FROM appointments a
                JOIN users p ON p.id = a.patient_id
                JOIN doctors d ON d.id = a.doctor_id
                JOIN users u ON u.id = d.user_id
                JOIN specializations s ON s.id = d.specialization_id
                LEFT JOIN prescriptions pr ON pr.appointment_id = a.id';
    }

    private function appointmentFilterSql(array $filters): array
    {
        $conditions = [];
        $types = '';
        $params = [];

        if (!empty($filters['doctor_id'])) {
            $conditions[] = 'a.doctor_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['doctor_id'];
        }
        if (!empty($filters['patient_id'])) {
            $conditions[] = 'a.patient_id = ?';
            $types .= 'i';
            $params[] = (int) $filters['patient_id'];
        }
        if (!empty($filters['patient_name'])) {
            $conditions[] = 'p.name LIKE ?';
            $types .= 's';
            $params[] = '%' . $filters['patient_name'] . '%';
        }
        if (!empty($filters['status'])) {
            $conditions[] = 'a.status = ?';
            $types .= 's';
            $params[] = $filters['status'];
        }
        if (!empty($filters['from'])) {
            $conditions[] = 'a.appt_date >= ?';
            $types .= 's';
            $params[] = $filters['from'];
        }
        if (!empty($filters['to'])) {
            $conditions[] = 'a.appt_date <= ?';
            $types .= 's';
            $params[] = $filters['to'];
        }
        if (!empty($filters['active'])) {
            $conditions[] = 'a.status IN ("pending","confirmed")';
        }

        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $types, $params];
    }
}
