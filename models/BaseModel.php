<?php

abstract class BaseModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function execute(string $sql, string $types = '', array $params = [])
    {
        return $this->db->query($sql, $types, $params);
    }

    protected function one(string $sql, string $types = '', array $params = [])
    {
        $result = $this->execute($sql, $types, $params);
        return $result instanceof mysqli_result ? $result->fetch_assoc() : null;
    }

    protected function all(string $sql, string $types = '', array $params = [])
    {
        $result = $this->execute($sql, $types, $params);
        return $result instanceof mysqli_result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
