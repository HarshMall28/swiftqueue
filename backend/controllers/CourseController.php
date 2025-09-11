<?php
require_once __DIR__ . '/../models/Course.php';

class CourseController {
    private $course;

    public function __construct(PDO $db) {
        $this->course = new Course($db);
    }

    public function getAll() {
        $courses = $this->course->getAllCourses();
        echo json_encode($courses);
    }

    public function create($data) {
    $id = $this->course->createCourse($data);
    echo json_encode(["success" => true, "id" => $id]);
}


    public function update($id, $data) {
        $success = $this->course->updateCourse($id, $data);
        echo json_encode(["success" => $success]);
    }

    public function delete($id) {
        $success = $this->course->deleteCourse($id);
        echo json_encode(["success" => $success]);
    }
}
