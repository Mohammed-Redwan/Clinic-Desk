<?php

class Database
{
    private static $instance = null;
    private $conn;

    private function __construct()
    {
        require_once APP_ROOT . '/config/database.php';

        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        if ($this->conn->connect_errno) {
            throw new RuntimeException('Database connection failed.');
        }

        $this->conn->set_charset('utf8mb4');
        $this->initializeDatabase();

        if (!$this->conn->select_db(DB_NAME)) {
            throw new RuntimeException('Database selection failed.');
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function query(string $sql, string $types = '', array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Database query failed.');
        }

        if ($types !== '' && $params) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            throw new RuntimeException('Database query failed.');
        }

        $result = $stmt->get_result();
        return $result ?: true;
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    private function initializeDatabase()
    {
        $database = $this->conn->real_escape_string(DB_NAME);
        $this->runSchemaStatement("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $this->conn->select_db(DB_NAME);

        $this->runSchemaStatement("
            CREATE TABLE IF NOT EXISTS users (
              id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              name        VARCHAR(120)  NOT NULL,
              email       VARCHAR(180)  NOT NULL UNIQUE,
              password    VARCHAR(255)  NOT NULL,
              role        ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
              phone       VARCHAR(20)   DEFAULT NULL,
              avatar      VARCHAR(255)  DEFAULT NULL,
              is_active   TINYINT(1)    NOT NULL DEFAULT 1,
              created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->runSchemaStatement("
            CREATE TABLE IF NOT EXISTS specializations (
              id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              name  VARCHAR(100) NOT NULL UNIQUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->runSchemaStatement("
            CREATE TABLE IF NOT EXISTS doctors (
              id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              user_id            INT UNSIGNED NOT NULL UNIQUE,
              specialization_id  INT UNSIGNED NOT NULL,
              bio                TEXT         DEFAULT NULL,
              consultation_fee   DECIMAL(8,2) NOT NULL DEFAULT 0.00,
              available_days     VARCHAR(50)  NOT NULL DEFAULT 'Sun,Mon,Tue,Wed,Thu',
              FOREIGN KEY (user_id)           REFERENCES users(id) ON DELETE CASCADE,
              FOREIGN KEY (specialization_id) REFERENCES specializations(id) ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->runSchemaStatement("
            CREATE TABLE IF NOT EXISTS appointments (
              id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              patient_id    INT UNSIGNED NOT NULL,
              doctor_id     INT UNSIGNED NOT NULL,
              appt_date     DATE         NOT NULL,
              appt_time     TIME         NOT NULL,
              status        ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
              reason        VARCHAR(255) DEFAULT NULL,
              doctor_notes  TEXT         DEFAULT NULL,
              created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
              UNIQUE KEY no_double_booking (doctor_id, appt_date, appt_time),
              FOREIGN KEY (patient_id) REFERENCES users(id)    ON DELETE CASCADE,
              FOREIGN KEY (doctor_id)  REFERENCES doctors(id)  ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->runSchemaStatement("
            CREATE TABLE IF NOT EXISTS prescriptions (
              id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              appointment_id  INT UNSIGNED NOT NULL UNIQUE,
              diagnosis       TEXT         NOT NULL,
              medications     TEXT         NOT NULL,
              notes           TEXT         DEFAULT NULL,
              file_path       VARCHAR(255) DEFAULT NULL,
              created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->seedDefaults();
    }

    private function seedDefaults()
    {
        $adminHash = password_hash('Admin@1234', PASSWORD_BCRYPT);
        $adminName = 'Admin';
        $adminEmail = 'admin@clinic.local';
        $adminRole = 'admin';

        $stmt = $this->conn->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            throw new RuntimeException('Database seed failed.');
        }
        $stmt->bind_param('ssss', $adminName, $adminEmail, $adminHash, $adminRole);
        $stmt->execute();

        $specializations = [
            'General Practice',
            'Cardiology',
            'Dermatology',
            'Pediatrics',
            'Orthopedics',
            'Neurology',
            'Ophthalmology',
            'ENT',
            'Psychiatry',
        ];

        $stmt = $this->conn->prepare('INSERT IGNORE INTO specializations (name) VALUES (?)');
        if (!$stmt) {
            throw new RuntimeException('Database seed failed.');
        }

        foreach ($specializations as $name) {
            $stmt->bind_param('s', $name);
            $stmt->execute();
        }
    }

    private function runSchemaStatement(string $sql)
    {
        if (!$this->conn->query($sql)) {
            throw new RuntimeException('Database setup failed.');
        }
    }
}
