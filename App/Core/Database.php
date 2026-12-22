<?php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset = "utf8mb4";
    public $conn;

        public function getConnection(){
        $this->conn = null;

        $this->host     = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $port           = $_ENV['DB_PORT'] ?? '3306';
        $this->db_name  = $_ENV['DB_NAME'] ?? 'final_desarrollo_web';
        $this->username = $_ENV['DB_USER'] ?? 'root';
        $this->password = $_ENV['DB_PASS'] ?? '';

        try {
            $dsn = "mysql:host={$this->host};port={$port};dbname={$this->db_name};charset={$this->charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $exception) {
            throw new Exception("Error crítico de conexión: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
