<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Players - CruPulse Admin</title>
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header"><h1>Manage Players</h1></header>
        <div class="admin-card">
            <h2>Add New Player</h2>
            <form action="handle_add_player.php" method="post">
                <div class="form-group">
                    <label for="player_name">Player Name</label>
                    <input type="text" id="player_name" name="player_name" required>
                </div>
                <div class="form-group">
                    <label for="team_id">Assign to Team</label>
                    <select id="team_id" name="team_id" required>
                        <option value="">-- Select Team --</option>
                        <?php
                        $result = $conn->query("SELECT * FROM teams ORDER BY name ASC");
                        while ($team = $result->fetch_assoc()) {
                            echo '<option value="' . $team['id'] . '">' . htmlspecialchars($team['name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="add_player" class="btn-primary">Add Player</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>