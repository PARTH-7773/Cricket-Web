<?php
session_start();
include 'header.php';
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


// Get the match ID from the URL
$match_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch match details to make sure the current user is the one who created it
$sql = "SELECT * FROM community_matches WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $match_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p>Error: Match not found or you do not have permission to score it.</p>";
    include 'footer.php';
    exit();
}
$match = $result->fetch_assoc();
?>

<style>
    /* 🏏 */
    .update {
        margin-bottom: 1rem;
        color: var(--live-color);
    }

    .live-score {
        margin-bottom: 1rem;
        color: #c9f5eaff;
    }

    .versis {
        text-align: center;
        color: #4cb6fcff;
        /* text-decoration: underline silver ; */
    }

    .scoring-container {
        margin-bottom: 6rem;
    }
    .scoring-container .random{
        padding-bottom:5rem;
    }

</style>

<h2 class="live-score">📺Live Scoring Panel</h2>
<div class="scoring-container" style="max-width: 800px; margin: 7rem auto;">
    <div class="random">
        <h2 class="versis"><?php echo htmlspecialchars($match['team_a_name']); ?> ⚔️ <?php echo htmlspecialchars($match['team_b_name']); ?></h2>

        <div class="scoreboard" style="display:flex; justify-content:space-around; margin: 2rem 0; font-size: 1.5rem;">
            <div id="team_a_display"><?php echo htmlspecialchars($match['team_a_name']); ?>: <strong><?php echo htmlspecialchars($match['team_a_score']); ?></strong></div>
            <div id="team_b_display"><?php echo htmlspecialchars($match['team_b_name']); ?>: <strong><?php echo htmlspecialchars($match['team_b_score']); ?></strong></div>
        </div>

        <div class="controls" style="text-align:center;">
            <h4 class="update" style="margin-bottom: 1rem;">Update Score</h4>
            <div class="team-controls">
                <h5 style="margin-bottom: .5rem;"><?php echo htmlspecialchars($match['team_a_name']); ?></h5>
                <button onclick="updateScore('team_a', 1)">+1 Run</button>
                <button onclick="updateScore('team_a', 2)">+2 Run</button>
                <button onclick="updateScore('team_a', 3)">+3 Run</button>
                <button onclick="updateScore('team_a', 4)">+4 Runs</button>
                <button onclick="updateScore('team_a', 6)">+6 Runs</button>
                <button onclick="updateScore('team_a', 'wicket')">+Wicket</button>
            </div>
            <div class="team-controls" style="margin-top: 1rem;">
                <h5 style="margin-bottom: .5rem;"><?php echo htmlspecialchars($match['team_b_name']); ?></h5>
                <button onclick="updateScore('team_b', 1)">+1 Run</button>
                <button onclick="updateScore('team_b', 2)">+2 Run</button>
                <button onclick="updateScore('team_b', 3)">+3 Run</button>
                <button onclick="updateScore('team_b', 4)">+4 Runs</button>
                <button onclick="updateScore('team_b', 6)">+6 Runs</button>
                <button onclick="updateScore('team_b', 'wicket')">+Wicket</button>
            </div>
        </div>
    </div>
</div>

<script>
    function updateScore(team, action) {
        // Use Fetch API to send data to the server without reloading
        fetch('handle_score_update.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    match_id: <?php echo $match_id; ?>,
                    team: team,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the score on the page with the new data from the server
                    document.getElementById('team_a_display').querySelector('strong').textContent = data.team_a_score;
                    document.getElementById('team_b_display').querySelector('strong').textContent = data.team_b_score;
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
</script>

<?php include 'footer.php'; ?>