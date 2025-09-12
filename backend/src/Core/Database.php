<?php
declare(strict_types=1);

namespace Harshmall\Backend\Core;
use PDO;
use PDOException;

/**
 * Handles MySQL connection setup using PDO and project configuration.
 */

class Database {
    private PDO $conn;
    private string $host;
    private string $db_name;
    private string $username;
    private string $password;

    public function __construct() {
        $config = require __DIR__ . '/../../config.php';
        $this->host = $config['DB_HOST'];
        $this->db_name = $config['DB_NAME'];
        $this->username = $config['DB_USER'];
        $this->password = $config['DB_PASS'];

    }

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
