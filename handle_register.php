<?php
include 'db.php'; // Include your database connection

if (isset($_POST['register_submit'])) {
    
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- Validation ---
    // 1. Check for empty fields
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: register.php?error=emptyfields");
        exit();
    }
    
    // 2. Check for invalid email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=invalidemail");
        exit();
    }

    // 3. Check if passwords match
    if ($password !== $confirm_password) {
        header("Location: register.php?error=passwordcheck");
        exit();
    }

    // 4. Check if email already exists in the database
    $sql = "SELECT email FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        header("Location: register.php?error=emailtaken");
        exit();
    }
    $stmt->close();

    // --- If validation passes, create the user ---

    // 1. Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 2. Insert the new user into the database using a prepared statement
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        // Redirect to login page with a success message
        header("Location: login.php?success=registered");
        exit();
    } else {
        // Handle database error
        header("Location: register.php?error=dberror");
        exit();
    }
    
    $stmt->close();
    $conn->close();

} else {
    // If the form wasn't submitted, redirect to the registration page
    header("Location: register.php");
    exit();
}
?>