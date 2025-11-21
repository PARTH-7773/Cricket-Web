<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Teams & Squads - CricPulse Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header"><h1>Manage Teams & Squads</h1></header>
        <div class="admin-card">
            <h2>Add New Team with Squad</h2>
            <form action="handle_add_team.php" method="post">
                <div class="form-group">
                    <label>Team Name</label>
                    <input type="text" name="team_name" required>
                </div>
                <div class="form-group">
                    <label>Player Squad (one name per line)</label>
                    <textarea name="players" rows="11" placeholder="Enter exactly 11 player names..." required></textarea>
                </div>
                <button type="submit" name="add_team" class="btn-primary">Add Team & Squad</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>