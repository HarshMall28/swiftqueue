<?php

declare(strict_types=1);

namespace Harshmall\Backend\Controllers;
use Harshmall\Backend\Models\User;
use PDO;

/**
 * Manages user authentication: register, login, logout, and session checks.
 */

class AuthController {
    private User $user;

    public function __construct(PDO $db) {
        $this->user = new User($db);

        // Start session if not already active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register(): void {
    $data = json_decode(file_get_contents("php://input"), true);

    try {
        $success = $this->user->register(
            trim($data['name']),
            strtolower(trim($data['email'])),
            $data['password']
        );

        if ($success) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(409);
            echo json_encode([
                "success" => false,
                "message" => "This email is already registered."
            ]);
        }
    } catch (\Exception $e) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Server error, please try again later."
        ]);
    }
}

    public function login(): void {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = $this->user->login($data['email'], $data['password']);

        if ($user) {
            // Prevent session fixation
            session_regenerate_id(true);

            // Store only essential info in session
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_email'] = $user['email'];

            echo json_encode([
                "success" => true,
                "user" => [
                    "id" => (int)$user['id'],
                    "name" => $user['name'],
                    "email" => $user['email']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Invalid credentials"
            ]);
        }
    }

    public function logout(): void {
        // Clear session safely
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        echo json_encode(["success" => true]);
    }

    public function checkAuth(): void {
        if (isset($_SESSION['user_id'])) {
            echo json_encode([
                "authenticated" => true,
                "user" => [
                    "id" => $_SESSION['user_id'],
                    "email" => $_SESSION['user_email']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["authenticated" => false]);
        }
    }
}
