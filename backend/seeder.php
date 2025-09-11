<?php
require_once "core/Database.php";

// Connect to DB and create DB if needed
$db = new Database();
$conn = $db->connect(true); // `true` → create DB if not exists

// 1. Create `courses` table
$createTableSQL = "
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL,
    start_datetime DATETIME NOT NULL,
    end_datetime DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";

try {
    $conn->exec($createTableSQL);
    echo "Courses table ready.\n";
} catch (PDOException $e) {
    die("Table creation failed: " . $e->getMessage());
}

// 2. Insert sample data
$dummyCourses = [
    ["React Basics", "active", "2025-09-15 09:00:00", "2025-09-15 12:00:00"],
    ["Cybersecurity 101", "inactive", "2025-09-18 14:00:00", "2025-09-18 17:00:00"],
    ["PHP for Beginners", "active", "2025-09-20 10:00:00", "2025-09-20 13:00:00"],
    ["Intro to Cloud", "active", "2025-09-22 11:00:00", "2025-09-22 14:00:00"],
    ["Laravel Bootcamp", "inactive", "2025-09-25 15:00:00", "2025-09-25 18:00:00"]
];

try {
    $stmt = $conn->prepare("INSERT INTO courses (name, status, start_datetime, end_datetime) VALUES (?, ?, ?, ?)");

    foreach ($dummyCourses as $course) {
        $stmt->execute($course);
    }

    echo "Dummy data inserted.\n";
} catch (PDOException $e) {
    die("Seeding failed: " . $e->getMessage());
}

// 3. Create users table if not exists
$createUsersTableSQL = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";

try {
    $conn->exec($createUsersTableSQL);
    echo "Users table ready.\n";
} catch (PDOException $e) {
    die("Users table creation failed: " . $e->getMessage());
}

// 4. Insert default admin user (if not exists)
$defaultEmail = "admin@admin.com";
$checkUserStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkUserStmt->execute([$defaultEmail]);

if ($checkUserStmt->rowCount() === 0) {
    $hashedPassword = password_hash("admin123", PASSWORD_DEFAULT);

    $insertUserStmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );

    $insertUserStmt->execute(["Admin", $defaultEmail, $hashedPassword]);
    echo "Default admin user created: $defaultEmail / admin123\n";
} else {
    echo "Admin user already exists. Skipping insert.\n";
}
