<?php

class UserModel extends BaseModel
{
    public function findById(int $id): ?array
    {
        return $this->one('SELECT * FROM users WHERE id = ?', 'i', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->one('SELECT * FROM users WHERE email = ?', 's', [$email]);
    }

    public function create(array $data): int
    {
        $this->execute(
            'INSERT INTO users (name, email, password, role, phone, avatar, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'ssssssi',
            [
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone'] ?: null,
                $data['avatar'] ?? null,
                (int) ($data['is_active'] ?? 1),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->execute(
            'UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?',
            'sssi',
            [$data['name'], $data['phone'] ?: null, $data['avatar'] ?? null, $id]
        );
        return true;
    }

    public function updatePassword(int $id, string $newHash): bool
    {
        $this->execute('UPDATE users SET password = ? WHERE id = ?', 'si', [$newHash, $id]);
        return true;
    }

    public function getAllPaginated(int $page, string $role = ''): array
    {
        return $this->searchPaginated($page, '', $role);
    }

    public function countAll(string $role = ''): int
    {
        if ($role !== '') {
            $row = $this->one('SELECT COUNT(*) AS total FROM users WHERE role = ?', 's', [$role]);
            return (int) $row['total'];
        }

        $row = $this->one('SELECT COUNT(*) AS total FROM users');
        return (int) $row['total'];
    }

    public function toggleActive(int $id): bool
    {
        $this->execute('UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?', 'i', [$id]);
        return true;
    }

    public function find($id)
    {
        return $this->findById((int) $id);
    }

    public function allUsers($search = '')
    {
        return $this->searchPaginated(1, $search);
    }

    public function searchPaginated(int $page, string $search = '', string $role = ''): array
    {
        $paginator = new Paginator($this->countFiltered($search, $role), ITEMS_PER_PAGE, $page);
        [$where, $types, $params] = $this->userFilterSql($search, $role);
        $params[] = ITEMS_PER_PAGE;
        $params[] = $paginator->offset();

        return $this->all(
            'SELECT * FROM users' . $where . ' ORDER BY created_at DESC LIMIT ? OFFSET ?',
            $types . 'ii',
            $params
        );
    }

    public function countFiltered(string $search = '', string $role = ''): int
    {
        [$where, $types, $params] = $this->userFilterSql($search, $role);
        $row = $this->one('SELECT COUNT(*) AS total FROM users' . $where, $types, $params);
        return (int) $row['total'];
    }

    private function userFilterSql(string $search = '', string $role = ''): array
    {
        $conditions = [];
        $types = '';
        $params = [];

        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR email LIKE ?)';
            $types .= 'ss';
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
        }

        if ($role !== '') {
            $conditions[] = 'role = ?';
            $types .= 's';
            $params[] = $role;
        }

        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $types, $params];
    }

    public function updateUser($id, array $data)
    {
        $this->execute(
            'UPDATE users SET name = ?, email = ?, role = ?, phone = ?, is_active = ? WHERE id = ?',
            'ssssii',
            [$data['name'], $data['email'], $data['role'], $data['phone'] ?: null, (int) ($data['is_active'] ?? 1), (int) $id]
        );

        if (!empty($data['password'])) {
            $this->updatePassword((int) $id, password_hash($data['password'], PASSWORD_BCRYPT));
        }
    }

    public function updateDoctorAccount(int $id, array $data): void
    {
        $this->execute(
            'UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?',
            'sssi',
            [$data['name'], $data['email'], $data['phone'] ?: null, $id]
        );

        if (!empty($data['avatar'])) {
            $this->execute('UPDATE users SET avatar = ? WHERE id = ?', 'si', [$data['avatar'], $id]);
        }
    }

    public function updateProfile($id, array $data)
    {
        $this->execute('UPDATE users SET name = ?, phone = ? WHERE id = ?', 'ssi', [$data['name'], $data['phone'] ?: null, (int) $id]);
        if (!empty($data['password'])) {
            $this->updatePassword((int) $id, password_hash($data['password'], PASSWORD_BCRYPT));
        }
        if (!empty($data['avatar'])) {
            $this->execute('UPDATE users SET avatar = ? WHERE id = ?', 'si', [$data['avatar'], (int) $id]);
        }
    }

    public function toggle($id)
    {
        return $this->toggleActive((int) $id);
    }
}
