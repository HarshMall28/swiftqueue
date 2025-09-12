<?php

declare(strict_types=1);

namespace Harshmall\Backend\Models;
use PDO;
use PDOException;

/**
 * User model for interacting with the users table (register/login).
 */

class User {
    private PDO $conn;
    private string $table = "users";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function register(string $name, string $email, string $password): bool {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (name, email, password) VALUES (?, ?, ?)"
        );

        try {
            return $stmt->execute([$name, $email, $hashed]);
        } catch (PDOException $e) {
            // Duplicate entry (SQLSTATE 23000)
            if ($e->getCode() === "23000") {
                return false;
            }
            throw $e; // rethrow any other DB error
        }
    }

    public function login(string $email, string $password): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // never expose hash
            return $user;
        }

        return null;
    }
}
