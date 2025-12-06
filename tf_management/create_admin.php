<?php
include 'db.php';

$name = "Admin";
$email = "admin@turf.com";
$password = "admin123";
$role = "admin";

$hashed = password_hash($password, PASSWORD_DEFAULT);

// Delete existing (optional)
$conn->query("DELETE FROM users WHERE email = '$email'");

// Create new admin
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashed, $role);

if ($stmt->execute()) {
    echo "✅ Admin created successfully.<br>Email: $email<br>Password: $password";
} else {
    echo "❌ Failed to create admin.";
}
?>
