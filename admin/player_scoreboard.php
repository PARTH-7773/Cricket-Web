<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php"); exit();
}
$match_id = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;
// Fetch match and player score data...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Player Scoreboard - CruPulse Admin</title>
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header"><h1>Player-wise Scoreboard</h1></header>
        <div class="admin-card">
            <?php
                // PHP logic to fetch from player_scores table and loop through results
                // to build the batting and bowling tables.
                print_r("hello broo");
                
             ?>
        </div>
    </main>
</div>
</body>
</html>