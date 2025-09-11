<?php
require_once "../middleware/cors.php";
require_once "../core/Database.php";
require_once "../controllers/CourseController.php";

parse_str($_SERVER['QUERY_STRING'], $query);
$id = $query['id'] ?? null;

$data = json_decode(file_get_contents("php://input"), true);

$db = new Database();
$conn = $db->connect();

$controller = new CourseController($conn);
$controller->update((int)$id, $data);
