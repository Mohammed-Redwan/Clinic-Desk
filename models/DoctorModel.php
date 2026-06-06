<?php

class DoctorModel extends BaseModel
{
    public function findByUserId(int $userId): ?array
    {
        return $this->one(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name AS specialization
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.user_id = ?',
            'i',
            [$userId]
        );
    }

    public function getAll(): array
    {
        return $this->all(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name AS specialization
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE u.is_active = 1
             ORDER BY u.name'
        );
    }

    public function getAllPaginated(int $page): array
    {
        $offset = (new Paginator($this->countAll(), ITEMS_PER_PAGE, $page))->offset();
        return $this->all(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name AS specialization
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE u.is_active = 1
             ORDER BY u.name LIMIT ? OFFSET ?',
            'ii',
            [ITEMS_PER_PAGE, $offset]
        );
    }

    public function countAll(): int
    {
        $row = $this->one(
            'SELECT COUNT(*) AS total
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             WHERE u.is_active = 1'
        );
        return (int) $row['total'];
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) VALUES (?, ?, ?, ?, ?)',
            'iisds',
            [(int) $data['user_id'], (int) $data['specialization_id'], $data['bio'] ?: null, (float) $data['consultation_fee'], normalize_days($data['available_days'] ?? [])]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $doctorId, array $data): bool
    {
        $this->execute(
            'UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? WHERE id = ?',
            'isdsi',
            [(int) $data['specialization_id'], $data['bio'] ?: null, (float) $data['consultation_fee'], normalize_days($data['available_days'] ?? []), $doctorId]
        );
        return true;
    }

    public function find($id)
    {
        return $this->one(
            'SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name AS specialization
             FROM doctors d
             JOIN users u ON u.id = d.user_id
             JOIN specializations s ON s.id = d.specialization_id
             WHERE d.id = ?',
            'i',
            [(int) $id]
        );
    }

    public function findByUser($userId)
    {
        return $this->findByUserId((int) $userId);
    }

    public function allDoctors()
    {
        return $this->getAll();
    }

    public function activeDoctors()
    {
        return $this->getAll();
    }

    public function updateDoctor($id, array $data)
    {
        return $this->update((int) $id, $data);
    }
}
