<?php
// Change these if your MySQL login is different (these are XAMPP defaults)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'stationery_db');
$conn->set_charset('utf8mb4');

// First run: create the default admin (admin / admin123) with a hashed password
if ($conn->query('SELECT COUNT(*) FROM admins')->fetch_row()[0] == 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username,password) VALUES ('admin',?)");
    $stmt->bind_param('s', $hash);
    $stmt->execute();
}
