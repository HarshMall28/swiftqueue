<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';
use Harshmall\Backend\Core\Database;

/**
 * Seeder script to create tables and insert sample data for testing.
 */

$db = new Database();
$conn = $db->connect(true); 

// Create courses table
$conn->exec("
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL,
    start_datetime DATETIME NOT NULL,
    end_datetime DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

// Create users table
$conn->exec("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

// Clear old courses 
$conn->exec("TRUNCATE TABLE courses");

$dummyCourses = [
    ["Mathematics for Engineers", "active", "2025-09-15 09:00:00", "2025-09-15 11:00:00"],
    ["Introduction to Physics", "active", "2025-09-16 10:00:00", "2025-09-16 12:00:00"],
    ["Chemistry Basics", "inactive", "2025-09-17 13:00:00", "2025-09-17 15:00:00"],
    ["History of Modern Europe", "active", "2025-09-18 09:00:00", "2025-09-18 11:00:00"],
    ["English Literature", "active", "2025-09-19 14:00:00", "2025-09-19 16:00:00"],
    ["Computer Science Fundamentals", "active", "2025-09-20 10:00:00", "2025-09-20 13:00:00"],
    ["Cybersecurity Basics", "inactive", "2025-09-21 12:00:00", "2025-09-21 15:00:00"],
    ["Art & Design Workshop", "active", "2025-09-22 09:30:00", "2025-09-22 11:30:00"],
    ["Biology Lab Practices", "active", "2025-09-23 13:00:00", "2025-09-23 15:00:00"],
    ["Economics and Finance", "inactive", "2025-09-24 11:00:00", "2025-09-24 13:00:00"],
    ["Data Structures & Algorithms", "active", "2025-09-26 09:00:00", "2025-09-26 12:00:00"],
    ["Machine Learning Basics", "inactive", "2025-09-27 10:00:00", "2025-09-27 13:00:00"],
    ["Artificial Intelligence Fundamentals", "active", "2025-09-28 14:00:00", "2025-09-28 17:00:00"],
    ["Database Systems", "active", "2025-09-29 09:30:00", "2025-09-29 11:30:00"],
    ["Operating Systems Concepts", "inactive", "2025-09-30 15:00:00", "2025-09-30 18:00:00"],
    ["Software Engineering Principles", "active", "2025-10-01 10:00:00", "2025-10-01 13:00:00"],
    ["Business Management 101", "active", "2025-10-02 09:00:00", "2025-10-02 11:00:00"],
    ["Environmental Science", "inactive", "2025-10-03 14:00:00", "2025-10-03 16:00:00"],
    ["Psychology of Learning", "active", "2025-10-04 12:00:00", "2025-10-04 14:00:00"],
    ["Statistics for Data Science", "active", "2025-10-05 09:00:00", "2025-10-05 12:00:00"]
];

$stmt = $conn->prepare("INSERT INTO courses (name, status, start_datetime, end_datetime) VALUES (?, ?, ?, ?)");
foreach ($dummyCourses as $course) {
    $stmt->execute($course);
}
echo "Dummy courses inserted.\n";

// Default admin
$defaultEmail = "admin@admin.com";
$checkUserStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkUserStmt->execute([$defaultEmail]);

if ($checkUserStmt->rowCount() === 0) {
    $hashedPassword = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)")
         ->execute(["Admin", $defaultEmail, $hashedPassword]);
    echo "Default admin created: $defaultEmail / admin123\n";
} else {
    echo "Admin already exists.\n";
}
