<?php
require_once "../../middleware/cors.php";
require_once "../../core/Database.php";
require_once "../../controllers/AuthController.php";

session_start();

$data = json_decode(file_get_contents("php://input"), true);

$db = new Database();
$conn = $db->connect();

$controller = new AuthController($conn);
$controller->register($data);
