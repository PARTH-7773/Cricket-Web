<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php';

// Security Check: Only allow logged-in admins
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Community Matches - CricPulse Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?php include 'admin_style.css'; ?></style>
    <style>
        /* Styles for the action links in the table */
        :root{
            --live-color: #dc3545;
        }
        .action-links a {
            text-decoration: none;
            font-weight: bold;
            margin-right: 15px;
            transition: opacity 0.3s;
        }
        .action-links a:hover {
            opacity: 0.8;
        }
        .link-live { color: #28a745; } /* Green */
        .link-scoreboard { color: #17a2b8; } /* Teal */
        .btn-primary {
             text-decoration:none;
             color:#fff;
             padding:10px 15px;
             border-radius:8px;
             background-color: var(--live-color);
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header">
            <h1>Manage Community Matches</h1>
            <a href="add_match.php" class="btn-primary">Add New Match</a>
        </header>
        <div class="admin-card">
            <h2>All Matches</h2>
            <table class="content-table">
                <thead>
                    <tr>
                        <th>Match</th>
                        <th>Tournament</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT cm.*, t.name as tournament_name FROM community_matches cm JOIN tournaments t ON cm.tournament_id = t.id ORDER BY cm.id DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($match = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($match['team_a_name']); ?> vs <?php echo htmlspecialchars($match['team_b_name']); ?></td>
                            <td><?php echo htmlspecialchars($match['tournament_name']); ?></td>
                            <td><?php echo htmlspecialchars($match['status'] ?? 'Upcoming'); ?></td>
                            <td class="action-links">
                                <a href="score_match.php?id=<?php echo $match['id']; ?>" class="link-live">Live Score</a>
                                <a href="player_scoreboard.php?match_id=<?php echo $match['id']; ?>" class="link-scoreboard">View Scoreboard</a>
                                <a href="delete_match.php?id=<?php echo $match['id']; ?>" class="action-link-delete" onclick="return confirm('Are you sure you want to delete this match? This cannot be undone.');">Delete</a>
                            </td>
                        </tr>
                    <?php } } else { echo "<tr><td colspan='4'>No matches found.</td></tr>"; } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>