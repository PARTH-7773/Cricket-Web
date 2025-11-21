<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - CruPulse</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header">
            <h1>Dashboard</h1>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
        </header>
        <div class="admin-card">
            <h2>Overview</h2>
            <p>This is the main dashboard. You can manage your website using the navigation on the left.</p>
        </div>
    </main>
</div>
</body>
</html>