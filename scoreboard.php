<?php
include 'header.php'; // Use the regular public header
include 'db.php';

// Get the match ID from the URL (e.g., scoreboard.php?match_id=1)
$match_id = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;

$match_details = null;
$player_scores = [];

if ($match_id > 0) {
    // Fetch main match details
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
<style>
    /* Styles for the public scoreboard page */
    .scoreboard-wrapper {
        background-color: var(--card-bg-color);
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }
    .scoreboard-header {
        text-align: center;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }
    .scoreboard-header h2 { margin: 0; font-size: 2rem; }
    .scoreboard-header p { font-size: 1.2rem; margin-top: 0.5rem; }
    .scoreboard-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    .scoreboard-table th, .scoreboard-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }
    .scoreboard-table thead th {
        background-color: rgba(0,0,0,0.2);
        font-weight: 500;
    }
    .table-caption {
        font-size: 1.5rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }
</style>

<div class="scoreboard-wrapper">
    <?php if ($match_details): ?>
        <div class="scoreboard-header">
            <h2><?php echo htmlspecialchars($match_details['team_a_name']); ?> vs <?php echo htmlspecialchars($match_details['team_b_name']); ?></h2>
            <p><strong>Total Score:</strong> <?php echo htmlspecialchars($match_details['team_a_score']); ?> | <?php echo htmlspecialchars($match_details['team_b_score']); ?></p>
        </div>
        
        <h3 class="table-caption">Batting Statistics</h3>
        <table class="scoreboard-table">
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
                <?php foreach($player_scores as $score): if($score['balls_faced'] > 0): // Only show players who batted ?>
                    <tr>
                        <td><?php echo htmlspecialchars($score['player_name']); ?></td>
                        <td><?php echo $score['is_out'] ? 'Out' : 'Not Out'; ?></td>
                        <td><?php echo $score['runs_scored']; ?></td>
                        <td><?php echo $score['balls_faced']; ?></td>
                        <td><?php echo $score['fours']; ?></td>
                        <td><?php echo $score['sixes']; ?></td>
                    </tr>
                <?php endif; endforeach; ?>
                 <?php if (empty($player_scores)) echo "<tr><td colspan='6'>Yet to bat.</td></tr>"; ?>
            </tbody>
        </table>
        
        <h3 class="table-caption" style="margin-top: 2.5rem;">Bowling Statistics</h3>
        <table class="scoreboard-table">
            <thead>
                <tr>
                    <th>Player Name</th>
                    <th>Overs</th>
                    <th>Runs</th>
                    <th>Wickets</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($player_scores as $score): if($score['overs_bowled'] > 0): // Only show players who bowled ?>
                    <tr>
                        <td><?php echo htmlspecialchars($score['player_name']); ?></td>
                        <td><?php echo $score['overs_bowled']; ?></td>
                        <td><?php echo $score['runs_conceded']; ?></td>
                        <td><?php echo $score['wickets_taken']; ?></td>
                    </tr>
                <?php endif; endforeach; ?>
                 <?php if (empty($player_scores)) echo "<tr><td colspan='4'>Yet to bowl.</td></tr>"; ?>
            </tbody>
        </table>

    <?php else: ?>
        <p>Match not found. Please select a valid match from the community page.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>