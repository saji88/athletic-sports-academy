<?php
// create_admin_saji.php
include 'config.php';

// Desired admin credentials (plain password only here; script hashes it)
$username = 'saji';
$password_plain = 'saji88';

// Create table if not exists
$create = "
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
if (!$conn->query($create)) {
    die("Failed to create table: " . $conn->error);
}

// Remove any existing admin rows (ensures only one admin exists)
if (!$conn->query("DELETE FROM `admin`")) {
    die("Failed to clear admin table: " . $conn->error);
}

// Insert saji with hashed password
$hash = password_hash($password_plain, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO `admin` (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);
if ($stmt->execute()) {
    echo "Admin user '{$username}' created successfully. Please delete this file (create_admin_saji.php) now.";
} else {
    echo "Insert failed: " . $stmt->error;
}
$stmt->close();
?>
