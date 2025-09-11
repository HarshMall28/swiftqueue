<?php
require_once "../../middleware/cors.php";
require_once "../../core/Database.php";
require_once "../../controllers/AuthController.php";

session_start();

$db = new Database();
$conn = $db->connect();

$controller = new AuthController($conn);
$controller->checkAuth();
