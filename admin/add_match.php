<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Fetch tournaments to populate the dropdown
$tournaments_query = $conn->query("SELECT id, name FROM tournaments ORDER BY name");
$tournaments_available = $tournaments_query->num_rows > 0;

// Fetch teams to populate the dropdowns
$teams_query = $conn->query("SELECT id, name FROM teams ORDER BY name");
$teams_available = $teams_query->num_rows > 0;

// Re-fetch teams for Team B dropdown if needed
if ($teams_available) {
    $teams_query_b = $conn->query("SELECT id, name FROM teams ORDER BY name");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Match - CricPulse Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?php include 'admin_style.css'; ?></style>
    <style>
        /* --- Modern Form UI with Animations --- */
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: flex; /* Use flexbox for label and link */
            justify-content: space-between; /* Space them out */
            align-items: center; /* Vertically align */
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group label .create-link {
            font-size: 0.85em; /* Slightly smaller for the link */
            color: var(--admin-secondary); /* Highlight color */
            text-decoration: none;
            font-weight: 400; /* Lighter weight for the link */
            transition: color 0.3s;
        }
        .form-group label .create-link:hover {
            color: #ff7f99; /* Lighter shade on hover */
            text-decoration: underline;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--admin-secondary);
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.2);
        }
        .btn-primary {
            border:none;
            cursor:pointer;
            font-size:1rem;
            padding:12px 24px;
            border-radius:8px;
            background-color: green;
            color: var(--pure-white);
            transition: transform 0.2s, opacity 0.3s;
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header">
            <h1>Add New Match</h1>
        </header>
        <div class="admin-card">
            <?php
            if (isset($_GET['error']) && $_GET['error'] == 'notournament') {
                echo '<div class="message error">Please create a tournament first before adding a match.</div>';
            }
            if (isset($_GET['error']) && $_GET['error'] == 'noteams') {
                echo '<div class="message error">Please create at least two teams first.</div>';
            }
            ?>
            <form action="handle_add_match.php" method="post">
                <div class="form-group">
                    <label for="tournament_id">
                        Select Tournament
                        <a href="create_tournament.php" class="create-link"><i class="fas fa-plus-circle"></i> Create New</a>
                    </label>
                    <select id="tournament_id" name="tournament_id" <?php echo !$tournaments_available ? 'disabled' : ''; ?> required>
                        <option value="">-- Select Tournament --</option>
                        <?php if ($tournaments_available): ?>
                            <?php while($tournament = $tournaments_query->fetch_assoc()): ?>
                                <option value='<?php echo $tournament['id']; ?>'><?php echo htmlspecialchars($tournament['name']); ?></option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No Tournaments Available</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="team_a_id">
                        Select Team A
                        <a href="manage_teams.php" class="create-link"><i class="fas fa-plus-circle"></i> Create New</a>
                    </label>
                    <select id="team_a_id" name="team_a_id" <?php echo !$teams_available ? 'disabled' : ''; ?> required>
                        <option value="">-- Select Team --</option>
                        <?php if ($teams_available): ?>
                            <?php mysqli_data_seek($teams_query, 0); // Reset pointer for Team A ?>
                            <?php while($team = $teams_query->fetch_assoc()): ?>
                                <option value='<?php echo $team['id']; ?>'><?php echo htmlspecialchars($team['name']); ?></option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No Teams Available</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="team_b_id">Select Team B
                        <a href="manage_teams.php" class="create-link"><i class="fas fa-plus-circle"></i> Create New</a>
                    </label>

                    <select id="team_b_id" name="team_b_id" <?php echo !$teams_available ? 'disabled' : ''; ?> required>
                        <option value="">-- Select Team --</option>
                        <?php if ($teams_available): ?>
                            <?php mysqli_data_seek($teams_query_b, 0); // Reset pointer for Team B ?>
                            <?php while($team = $teams_query_b->fetch_assoc()): ?>
                                <option value='<?php echo $team['id']; ?>'><?php echo htmlspecialchars($team['name']); ?></option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No Teams Available</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="total_overs">Number of Overs</label>
                    <input type="number" id="total_overs" name="total_overs" value="20" min="1" required>
                </div>
                <div class="form-group">
                    <label for="match_date">Match Date</label>
                    <input type="date" id="match_date" name="match_date" required>
                </div>
                <button type="submit" name="add_match" class="btn-primary" <?php echo (!$tournaments_available || !$teams_available) ? 'disabled' : ''; ?>>Create Match</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>