<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php'; // Go up one directory to find db.php

if (isset($_POST['login_submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Check if the user's role is 'admin'
            if ($user['role'] == 'admin') {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header("Location: index.php"); // Redirect to admin dashboard
                exit();
            } else {
                header("Location: admin_login.php?error=notadmin");
                exit();
            }
        } else {
            header("Location: admin_login.php?error=invalidcred");
            exit();
        }
    } else {
        header("Location: admin_login.php?error=invalidcred");
        exit();
    }
} else {
    header("Location: admin_login.php");
    exit();
}
?>