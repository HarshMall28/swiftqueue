<?php

declare(strict_types=1);

namespace Harshmall\Backend\Models;
use PDO;

/**
 * Course model for interacting with the courses table (CRUD).
 */

class Course {
    private $conn;
    private $table = "courses";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAllCourses(): array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

  public function createCourse(array $data): int {
    $query = "INSERT INTO {$this->table} (name, status, start_datetime, end_datetime)
              VALUES (:name, :status, :start_datetime, :end_datetime)";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([
        ":name" => $data['name'],
        ":status" => $data['status'],
        ":start_datetime" => $data['start_datetime'],
        ":end_datetime" => $data['end_datetime'],
    ]);
    $id = $this->conn->lastInsertId();
    if ($id === false) {
        throw new \RuntimeException("Failed to get last insert ID");
    }
    return (int) $id;
    
}


    public function updateCourse(int $id, array $data): bool {
        $query = "UPDATE {$this->table} SET 
                    name = :name, 
                    status = :status, 
                    start_datetime = :start_datetime, 
                    end_datetime = :end_datetime
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ":id" => $id,
            ":name" => $data['name'],
            ":status" => $data['status'],
            ":start_datetime" => $data['start_datetime'],
            ":end_datetime" => $data['end_datetime']
        ]);
    }

    public function deleteCourse(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}
