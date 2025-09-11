<?php
class Database {
    private $conn;

    public function __construct(
        private string $host = "localhost",
        private string $db_name = "swiftqueue",
        private string $username = "swift",
        private string $password = "swift"
    ) {}

    public function connect(bool $createDbIfNotExists = false): PDO {
        try {
            if ($createDbIfNotExists) {
                $temp = new PDO("mysql:host=$this->host", $this->username, $this->password);
                $temp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $temp->exec("CREATE DATABASE IF NOT EXISTS {$this->db_name}");
            }

            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $this->conn;
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
