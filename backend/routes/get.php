<?php
require_once "../middleware/cors.php";
require_once "../core/Database.php";
require_once "../controllers/CourseController.php";

$db = new Database();
$conn = $db->connect();

$controller = new CourseController($conn);
$controller->getAll();
