<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// If an admin is already logged in, redirect to the dashboard
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - CricPulse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style><?php include 'admin_style.css'; ?></style>
    
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            background-color: var(--admin-surface);
            padding: 2.5rem;
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            text-align: center;
        }
        .login-header h2 {
            color: #fff;
            margin-top: 0;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .login-header p {
            margin-bottom: 2rem;
            color: var(--admin-text-muted);
        }
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9em;
            color: var(--admin-text-muted);
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-size: 1rem;
        }
        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            background-color: var(--admin-secondary);
            color: white;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .btn-submit:hover {
            opacity: 0.9;
        }
        .error-message {
            color: var(--admin-secondary);
            margin-bottom: 1rem;
            background-color: rgba(233, 69, 96, 0.1);
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <h2><span class="icon">🏏</span> CricPulse Admin</h2>
        <p>Please log in to continue</p>
    </div>
    
    <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'invalidcred') echo '<p class="error-message">Invalid email or password.</p>';
        if ($_GET['error'] == 'notadmin') echo '<p class="error-message">Access Denied. You are not an admin.</p>';
    }
    ?>

    <form action="handle_admin_login.php" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" name="login_submit" class="btn-submit">Login</button>
    </form>
</div>

</body>
</html>