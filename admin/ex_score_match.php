<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}

$match_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($match_id === 0) {
    die("No match ID provided.");
}

$match_sql = "SELECT * FROM community_matches WHERE id = ?";
$stmt = $conn->prepare($match_sql);
$stmt->bind_param("i", $match_id);
$stmt->execute();
$match = $stmt->get_result()->fetch_assoc();

function getPlayersByTeamId($conn, $team_id)
{
    $players = [];
    if ($team_id) {
        $stmt = $conn->prepare("SELECT id, name FROM players WHERE team_id = ? ORDER BY name");
        $stmt->bind_param("i", $team_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $players[] = $row;
        }
    }
    return $players;
}

$team_a_players = getPlayersByTeamId($conn, $match['team_a_id']);
$team_b_players = getPlayersByTeamId($conn, $match['team_b_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Live Scoring - <?php echo htmlspecialchars($match['team_a_name']); ?> vs <?php echo htmlspecialchars($match['team_b_name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        <?php include 'admin_style.css'; ?>
    </style>
    <style>
        .scoreboard {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .scoring-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            align-items: center;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background-color: var(--admin-bg);
            color: var(--admin-text);
        }

        .full-span {
            grid-column: 1 / -1;
        }

        #recent-balls #log p {
            background: var(--admin-bg);
            padding: 8px;
            border-radius: 5px;
            margin: 5px 0;
            border-left: 3px solid var(--admin-primary);
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <?php include 'admin_sidebar.php'; ?>
        <main class="admin-main-content">
            <header class="admin-header">
                <h1>Live Scoring Panel</h1>
            </header>
            <div class="admin-card">
                <h2><?php echo htmlspecialchars($match['team_a_name']); ?> vs <?php echo htmlspecialchars($match['team_b_name']); ?></h2>
                <div id="scoreboard" class="scoreboard">
                    <strong><?php echo htmlspecialchars($match['team_a_name']); ?>:</strong> <span id="team_a_score_display"><?php echo $match['team_a_score']; ?></span> |
                    <strong><?php echo htmlspecialchars($match['team_b_name']); ?>:</strong> <span id="team_b_score_display"><?php echo $match['team_b_score']; ?></span>
                </div>
                <hr style="border-color: var(--admin-border); margin: 2rem 0;">
                <h3>Enter Ball Data</h3>
                <form id="scoring-form">
                    <input type="hidden" id="match_id" value="<?php echo $match_id; ?>">
                    <div class="scoring-form-grid">
                        <div class="form-group">
                            <label>Batting Team</label>
                            <select id="batting_team_select">
                                <option value="a"><?php echo htmlspecialchars($match['team_a_name']); ?></option>
                                <option value="b"><?php echo htmlspecialchars($match['team_b_name']); ?></option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Over & Ball (e.g., 0.1)</label>
                            <input type="text" id="over_ball" value="0.1" required>
                        </div>
                        <div class="form-group">
                            <label>Batsman on Strike</label>
                            <select id="batsman_id" required></select>
                        </div>
                        <div class="form-group">
                            <label>Current Bowler</label>
                            <select id="bowler_id" required></select>
                        </div>
                        <div class="form-group">
                            <label>Runs Scored</label>
                            <select id="runs_scored">
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                            </select>
                        </div>
                        <div class="form-group" style="display:flex; align-items:center; gap:10px;">
                            <label>Wicket?</label>
                            <input type="checkbox" id="is_wicket" style="width:auto;">
                        </div>
                    </div>
                    <div class="form-group full-span">
                        <label>Commentary</label>
                        <textarea id="commentary" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="border:none;cursor:pointer;">Add Ball</button>
                </form>
                <hr style="border-color: var(--admin-border); margin: 2rem 0;">
                <div id="recent-balls">
                    <h4>Recent Balls</h4>
                    <div id="log"></div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const totalOvers = <?php echo $match['total_overs']; ?>;
        const teamAPlayers = <?php echo json_encode($team_a_players); ?>;
        const teamBPlayers = <?php echo json_encode($team_b_players); ?>;

        function populateDropdown(selectElement, players) {
            selectElement.innerHTML = '<option value="">-- Select Player --</option>';
            players.forEach(p => {
                selectElement.innerHTML += `<option value="${p.id}">${p.name}</option>`;
            });
        }

        document.getElementById('scoring-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const ballData = {
                /* ... code to gather all form data ... */ };

            fetch('handle_ball_update.php', {
                    /* ... fetch options ... */ })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // This is the part that updates the admin scoreboard
                        document.getElementById('team_a_score_display').textContent = data.team_a_score;
                        document.getElementById('team_b_score_display').textContent = data.team_b_score;
                        // ... (code to update log and increment over/ball) ...
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        });

        function updatePlayerDropdowns() {
            const battingTeam = document.getElementById('batting_team_select').value;
            const batsmanSelect = document.getElementById('batsman_id');
            const bowlerSelect = document.getElementById('bowler_id');

            if (battingTeam === 'a') {
                populateDropdown(batsmanSelect, teamAPlayers);
                populateDropdown(bowlerSelect, teamBPlayers);
            } else {
                populateDropdown(batsmanSelect, teamBPlayers);
                populateDropdown(bowlerSelect, teamAPlayers);
            }
        }

        function incrementOverBall() {
            const overBallInput = document.getElementById('over_ball');
            let [over, ball] = overBallInput.value.split('.').map(Number);
            if (ball < 6) {
                ball++;
            } else {
                over++;
                ball = 1;
            }
            overBallInput.value = `${over}.${ball}`;
        }

        document.getElementById('batting_team_select').addEventListener('change', updatePlayerDropdowns);
        window.addEventListener('load', updatePlayerDropdowns);

        document.getElementById('scoring-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const overBall = document.getElementById('over_ball').value.split('.');

            // --- THIS IS THE FIX ---
            // This block correctly gathers all the data from your form
            const ballData = {
                match_id: document.getElementById('match_id').value,
                batting_team_select: document.getElementById('batting_team_select').value,
                batsman_id: document.getElementById('batsman_id').value,
                bowler_id: document.getElementById('bowler_id').value,
                over_number: overBall[0],
                ball_number: overBall[1],
                runs_scored: document.getElementById('runs_scored').value,
                is_wicket: document.getElementById('is_wicket').checked,
                commentary: document.getElementById('commentary').value
            };
            // --- END OF FIX ---

            fetch('handle_ball_update.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(ballData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('team_a_score_display').textContent = data.team_a_score;
                        document.getElementById('team_b_score_display').textContent = data.team_b_score;

                        const log = document.getElementById('log');
                        const newLogEntry = document.createElement('p');
                        newLogEntry.textContent = `(${data.over_ball}) ${data.commentary}`;
                        log.prepend(newLogEntry);

                        if (data.innings_over) {
                            alert('Innings complete!');
                            document.getElementById('scoring-form').style.display = 'none';
                        } else {
                            incrementOverBall();
                            document.getElementById('commentary').value = '';
                            document.getElementById('is_wicket').checked = false;
                        }
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
        });
    </script>

</body>

</html>