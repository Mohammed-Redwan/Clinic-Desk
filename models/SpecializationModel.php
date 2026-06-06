<?php

class SpecializationModel extends BaseModel
{
    public function getAll(): array
    {
        return $this->all('SELECT * FROM specializations ORDER BY name');
    }

    public function create(array $data): int
    {
        $this->execute('INSERT INTO specializations (name) VALUES (?)', 's', [$data['name']]);
        return $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $this->execute('DELETE FROM specializations WHERE id = ?', 'i', [$id]);
        return true;
    }

    public function isSafeToDelete(int $id): bool
    {
        $row = $this->one('SELECT COUNT(*) AS total FROM doctors WHERE specialization_id = ?', 'i', [$id]);
        return (int) $row['total'] === 0;
    }

    public function allSpecializations()
    {
        return $this->getAll();
    }

    public function save($name, $id = null)
    {
        if ($id) {
            $this->execute('UPDATE specializations SET name = ? WHERE id = ?', 'si', [$name, (int) $id]);
            return true;
        }

        $this->create(['name' => $name]);
        return true;
    }
}
