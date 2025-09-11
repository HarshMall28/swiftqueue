<?php
require_once "../middleware/cors.php";
require_once "../core/Database.php";
require_once "../controllers/CourseController.php";

$data = json_decode(file_get_contents("php://input"), true);

$db = new Database();
$conn = $db->connect();

$controller = new CourseController($conn);
$controller->create($data);
