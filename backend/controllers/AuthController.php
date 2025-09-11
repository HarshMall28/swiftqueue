<?php
require_once __DIR__ . '/../models/User.php';


class AuthController {
private $user;


public function __construct(PDO $db) {
$this->user = new User($db);
if (session_status() === PHP_SESSION_NONE) {
session_start();
}
}


public function register($data) {
$success = $this->user->register($data['name'], $data['email'], $data['password']);
echo json_encode(["success" => $success]);
}


public function login($data) {
$user = $this->user->login($data['email'], $data['password']);
if ($user) {
$_SESSION['user'] = $user; // store user session
echo json_encode(["success" => true, "user" => $user]);
} else {
http_response_code(401);
echo json_encode(["success" => false, "message" => "Invalid credentials"]);
}
}


public function logout() {
session_destroy();
echo json_encode(["success" => true]);
}


public function checkAuth() {
if (isset($_SESSION['user'])) {
echo json_encode(["authenticated" => true, "user" => $_SESSION['user']]);
} else {
echo json_encode(["authenticated" => false]);
}
}
}