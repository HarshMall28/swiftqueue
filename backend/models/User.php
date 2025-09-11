<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function register($name, $email, $password): bool {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (name, email, password) VALUES (?, ?, ?)"
        );

        return $stmt->execute([$name, $email, $hashed]);
    }

    public function login($email, $password): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // don't expose hash
            return $user;
        }

        return null;
    }
}
