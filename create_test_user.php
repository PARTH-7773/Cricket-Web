<?php
include 'db.php';

$name = 'Test User';
$email = 'test@example.com';
$password = 'password123'; // The password you will use to log in

// Hash the password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert the new user into the database
$sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<h1>Test user created successfully!</h1>";
    echo "<p>You can now log in with:</p>";
    echo "<p><strong>Email:</strong> test@example.com</p>";
    echo "<p><strong>Password:</strong> password123</p>";
} else {
    echo "Error creating user: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>