<?php
declare(strict_types=1);

namespace Harshmall\Backend\Controllers;
use Harshmall\Backend\Models\Course;
use PDO;

/**
 * Handles course CRUD operations with authentication checks.
 */

class CourseController {
    private Course $course;


    public function __construct(\PDO $db) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Block access if not logged in
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401); // Unauthorized
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }

        $this->course = new Course($db);
    }

    public function getAll(): void {
        echo json_encode($this->course->getAllCourses());
    }

    public function create(): void {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $this->course->createCourse($data);
        echo json_encode(["success" => true, "id" => $id]);
    }

    public function update($id): void {
         $id = (int) $id;
        $data = json_decode(file_get_contents("php://input"), true);
        $success = $this->course->updateCourse($id, $data);
        echo json_encode(["success" => $success]);
    }

    public function delete($id): void {
         $id = (int) $id;
        $success = $this->course->deleteCourse($id);
        echo json_encode(["success" => $success]);
    }
}
