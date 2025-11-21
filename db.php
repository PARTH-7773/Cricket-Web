<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');

// The password MUST be an empty string
define('DB_PASS', '7773');     

define('DB_NAME', 'batball_live_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");
?>