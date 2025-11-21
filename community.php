<?php
include 'header.php';
include 'db.php';
?>

<style>
    /* Your styles for the community page header and cards */
    .community-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background-color: var(--card-bg-color);
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }

    .community-header-text h1,
    .community-header-text p {
        margin: 0;
    }
</style>

<section class="community-header">
    <div class="community-header-text">
        <h1>Community Scores</h1>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
            echo "<p>Local matches, scored live by our admins.</p>";
        } 
        elseif(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'user'){
            echo "<p>Local matches, scored live by  user.</p>";
        }
        ?>
    </div>
    <div class="community-header-actions">
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
            <a href="admin/manage_matches.php" class="btn btn-primary" style="text-decoration:none;color:#fff;padding:12px 24px;border-radius:8px;">Manage Matches</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'user'): ?>
            <a href="add_match.php" class="btn btn-primary" style="text-decoration:none;color:#fff;padding:12px 24px;border-radius:8px;">Add Your Match </a>
        <?php endif; ?>
    </div>
</section>

<?php
// Fetch all tournaments that have at least one match
$sql_tournaments = "SELECT t.id, t.name FROM tournaments t JOIN community_matches cm ON t.id = cm.tournament_id GROUP BY t.id ORDER BY t.name ASC";
$tournaments_result = $conn->query($sql_tournaments);

if ($tournaments_result && $tournaments_result->num_rows > 0) {
    while ($tournament = $tournaments_result->fetch_assoc()) {
?>
        <section class="matches-section">
            <h2 class="section-title"><?php echo htmlspecialchars($tournament['name']); ?></h2>
            <div class="card-grid">
                <?php
                // Fetch all matches for the current tournament
                $tournament_id = $tournament['id'];
                $sql_matches = "SELECT * FROM community_matches WHERE tournament_id = ? ORDER BY id DESC";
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
                                <span class="team-score" id="match-<?php echo $match['id']; ?>-a"><?php echo htmlspecialchars($match['team_a_score']); ?></span>
                            </div>
                            <div class="team">
                                <span class="team-name"><?php echo htmlspecialchars($match['team_b_name']); ?></span>
                                <span class="team-score" id="match-<?php echo $match['id']; ?>-b"><?php echo htmlspecialchars($match['team_b_score']); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <p class="match-summary"><?php echo htmlspecialchars($match['status'] ?? 'Upcoming'); ?></p>
                            <a href="scoreboard.php?match_id=<?php echo $match['id']; ?>" class="btn-details">View Scoreboard</a>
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
    echo '<p class="no-matches-message">No community matches have been scheduled yet.</p>';
}

include 'footer.php';
?>

<script>
    function refreshLiveScores() {
        fetch('get_live_data.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.matches) {
                    data.matches.forEach(match => {
                        const teamA = document.getElementById(`match-${match.id}-a`);
                        const teamB = document.getElementById(`match-${match.id}-b`);
                        if (teamA) teamA.textContent = match.team_a_score;
                        if (teamB) teamB.textContent = match.team_b_score;
                    });
                }
            });
    }
    setInterval(refreshLiveScores, 10000);
    document.addEventListener('DOMContentLoaded', refreshLiveScores);
</script>