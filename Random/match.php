<!-- <?php
echo "hello";

?>
 -->


 <?php
include 'header.php';
include 'db.php';
?>

<section class="community-header">
    <h1>Community Scores</h1>
    <p>Local matches, submitted by players like you.</p>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="add_match.php" class="btn btn-primary">Add Your Match Score</a>
    <?php else: ?>
        <p class="login-prompt"><a href="login.php">Login to add your match score!</a></p>
    <?php endif; ?>
</section>

<?php
// 1. Fetch all tournaments that have at least one match
$sql_tournaments = "SELECT t.id, t.name 
                    FROM tournaments t 
                    JOIN community_matches cm ON t.id = cm.tournament_id 
                    GROUP BY t.id 
                    ORDER BY t.name ASC";
$tournaments_result = $conn->query($sql_tournaments);

if ($tournaments_result && $tournaments_result->num_rows > 0) {
    // 2. Loop through each tournament
    while ($tournament = $tournaments_result->fetch_assoc()) {
?>
        <section class="matches-section">
            <h2 class="section-title"><?php echo htmlspecialchars($tournament['name']); ?></h2>
            <div class="card-grid">
                <?php
                // 3. Fetch all matches for the current tournament
                $tournament_id = $tournament['id'];
                $sql_matches = "SELECT * FROM community_matches WHERE tournament_id = ? ORDER BY created_at DESC";
                $stmt = $conn->prepare($sql_matches);
                $stmt->bind_param("i", $tournament_id);
                $stmt->execute();
                $matches_result = $stmt->get_result();

                while ($match = $matches_result->fetch_assoc()) {
                ?>
                    <article class="match-card">
                        <div class="card-body">
                            <div class="team">
                                <span class="team-name"><?php echo htmlspecialchars($match['team_a_name']); ?></span>
                                <span id="match-<?php echo $match['id']; ?>-a" class="team-score"><?php echo htmlspecialchars($match['team_a_score']); ?></span>

                            </div>
                            <div class="team">
                                <span class="team-name"><?php echo htmlspecialchars($match['team_b_name']); ?></span>
                                <span id="match-<?php echo $match['id']; ?>-b" class="team-score"><?php echo htmlspecialchars($match['team_b_score']); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <p class="match-summary"><?php echo htmlspecialchars($match['result_summary']); ?></p>
                        </div>
                    </article>
                <?php }
                $stmt->close();
                ?>
            </div>
        </section>
<?php
    }
} else {
    echo '<p class="no-matches-message">No community matches have been added yet. Be the first!</p>';
}
?>
<script>
function refreshScores() {
    fetch('get_live_scores.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Loop through the scores from the server
                for (const match of data.scores) {
                    // Find the score elements on the page by their ID and update them
                    const teamA_element = document.getElementById(`match-${match.id}-a`);
                    const teamB_element = document.getElementById(`match-${match.id}-b`);

                    if (teamA_element) {
                        teamA_element.textContent = match.team_a_score;
                    }
                    if (teamB_element) {
                        teamB_element.textContent = match.team_b_score;
                    }
                }
            }
        });
}

// Call the function every 15 seconds (15000 milliseconds)
setInterval(refreshScores, 15000);
</script>



// At the bottom of community.php
<script>
function refreshLiveMatches() {
    // 1. Fetch data from a new backend script, e.g., get_live_data.php
    fetch('get_live_data.php')
        .then(response => response.json())
        .then(data => {
            // 2. Loop through all the live matches
            for (const match of data.live_matches) {
                // 3. Update the total score on the match card
                document.getElementById(`match-${match.id}-score`).textContent = match.total_score;
                
                // 4. Update a new 'live commentary' section under the card
                const commentaryBox = document.getElementById(`match-${match.id}-commentary`);
                commentaryBox.innerHTML = ''; // Clear old commentary
                for (const ball of match.recent_balls) {
                    commentaryBox.innerHTML += `<p>${ball.over}.${ball.ball}: ${ball.commentary}</p>`;
                }
            }
        });
}

setInterval(refreshLiveMatches, 10000); // Refresh every 10 seconds
</script>
<?php include 'footer.php'; ?>




                                          <!-- player_scoreboard.php -->


<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Get the match ID from the URL, e.g., player_scoreboard.php?match_id=1
$match_id = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;

$match_details = null;
$player_scores = [];

if ($match_id > 0) {
    // Fetch the main match details
    $match_sql = "SELECT * FROM community_matches WHERE id = ?";
    $stmt = $conn->prepare($match_sql);
    $stmt->bind_param("i", $match_id);
    $stmt->execute();
    $match_details = $stmt->get_result()->fetch_assoc();

    // Fetch all player scores for this match
    $scores_sql = "SELECT * FROM player_scores WHERE match_id = ?";
    $stmt2 = $conn->prepare($scores_sql);
    $stmt2->bind_param("i", $match_id);
    $stmt2->execute();
    $scores_result = $stmt2->get_result();
    while ($row = $scores_result->fetch_assoc()) {
        $player_scores[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Player Scoreboard - CruPulse Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header">
            <h1>Player-wise Scoreboard</h1>
        </header>

        <div class="admin-card">
            <?php if ($match_details): ?>
                <h2><?php echo htmlspecialchars($match_details['team_a_name']); ?> vs <?php echo htmlspecialchars($match_details['team_b_name']); ?></h2>
                <p><strong>Total Score:</strong> <?php echo htmlspecialchars($match_details['team_a_score']); ?> | <?php echo htmlspecialchars($match_details['team_b_score']); ?></p>
                <hr>

                <h3>Batting Statistics</h3>
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Player Name</th>
                            <th>Status</th>
                            <th>Runs</th>
                            <th>Balls</th>
                            <th>4s</th>
                            <th>6s</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($player_scores as $score): ?>
                            <?php if($score['balls_faced'] > 0): // Only show players who batted ?>
                            <tr>
                                <td><?php echo htmlspecialchars($score['player_name']); ?></td>
                                <td><?php echo $score['is_out'] ? 'Out' : 'Not Out'; ?></td>
                                <td><?php echo $score['runs_scored']; ?></td>
                                <td><?php echo $score['balls_faced']; ?></td>
                                <td><?php echo $score['fours']; ?></td>
                                <td><?php echo $score['sixes']; ?></td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <h3 style="margin-top: 2rem;">Bowling Statistics</h3>
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Player Name</th>
                            <th>Overs</th>
                            <th>Runs</th>
                            <th>Wickets</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($player_scores as $score): ?>
                            <?php if($score['overs_bowled'] > 0): // Only show players who bowled ?>
                            <tr>
                                <td><?php echo htmlspecialchars($score['player_name']); ?></td>
                                <td><?php echo $score['overs_bowled']; ?></td>
                                <td><?php echo $score['runs_conceded']; ?></td>
                                <td><?php echo $score['wickets_taken']; ?></td>
                            </tr>
                             <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <h2>Select a Match</h2>
                <p>Please select a match from the "Community Matches" page to view its detailed scoreboard.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>


                                            <!-- login.php -->


<?php 
// If user is already logged in, redirect to index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'header.php'; 
?>

<style>
    /* Styles for the login form */
    .form-container {
        max-width: 450px;
        margin: 3rem auto;
        padding: 2rem;
        background-color: var(--card-bg-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px var(--shadow-color);
    }
    .form-container h2 {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; }
    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--background-color);
        color: var(--text-color);
    }
    .btn-submit {
        width: 100%;
        padding: 0.75rem;
        border: none;
        border-radius: 8px;
        background-color: var(--primary-color);
        color: white;
        font-size: 1rem;
        cursor: pointer;
    }
    .form-footer-text {
        text-align: center;
        margin-top: 1.5rem;
    }
    .error-message, .success-message {
        margin-bottom: 1rem;
        text-align: center;
        padding: 10px;
        border-radius: 8px;
    }
    .error-message {
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.1);
    }
    .success-message {
        color: #155724;
        background-color: #d4edda;
    }
</style>

<div class="form-container">
    <h2>User Login</h2>

    <?php
    if (isset($_GET['success']) && $_GET['success'] == 'registered') {
        echo '<p class="success-message">Registration successful! Please log in.</p>';
    }
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'invalidcred') echo '<p class="error-message">Invalid email or password.</p>';
    }
    ?>

    <form action="handle_login.php" method="post">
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

    <p class="form-footer-text">Don't have an account? <a href="register.php">Sign up here</a>.</p>

</div>

<?php include 'footer.php'; ?>     


                                        <!--add_match.php styling  -->

      .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-size: 1rem;
        }

