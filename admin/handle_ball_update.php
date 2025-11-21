<?php
// Set the content type to JSON immediately
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'An unknown error occurred.'];

try {
    session_start();
    include '../db.php';

    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
        throw new Exception('Unauthorized');
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data)) {
        throw new Exception('No data received.');
    }

    $match_id = intval($data['match_id']);
    $batting_team_select = $data['batting_team_select'];
    $batsman_id = intval($data['batsman_id']);
    $bowler_id = intval($data['bowler_id']);
    $runs = intval($data['runs_scored']);
    $is_wicket = $data['is_wicket'] ? 1 : 0;
    $over_number = intval($data['over_number']);
    $ball_number = intval($data['ball_number']);
    $commentary = trim($data['commentary']);
   
    
    // Function to get player name from ID
    function getPlayerName($conn, $player_id) {
        $stmt = $conn->prepare("SELECT name FROM players WHERE id = ?");
        $stmt->bind_param("i", $player_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_assoc()['name'];
        return 'Unknown Player';
    }

    $batsman_name = getPlayerName($conn, $batsman_id);
    $bowler_name = getPlayerName($conn, $bowler_id);

    // 1. Update Batsman Score
    $sql_batsman = "INSERT INTO player_scores (match_id, player_id, player_name, runs_scored, balls_faced, is_out)
                    VALUES (?, ?, ?, ?, 1, ?)
                    ON DUPLICATE KEY UPDATE 
                    runs_scored = runs_scored + VALUES(runs_scored),
                    balls_faced = balls_faced + 1,
                    is_out = is_out + VALUES(is_out)";
    $stmt_batsman = $conn->prepare($sql_batsman);
    $stmt_batsman->bind_param("iisii", $match_id, $batsman_id, $batsman_name, $runs, $is_wicket);
    $stmt_batsman->execute();

    // 2. Update Bowler Score
    $sql_bowler = "INSERT INTO player_scores (match_id, player_id, player_name, runs_conceded, wickets_taken)
                   VALUES (?, ?, ?, ?, ?)
                   ON DUPLICATE KEY UPDATE
                   runs_conceded = runs_conceded + VALUES(runs_conceded),
                   wickets_taken = wickets_taken + VALUES(wickets_taken)";
    $stmt_bowler = $conn->prepare($sql_bowler);
    $stmt_bowler->bind_param("iissi", $match_id, $bowler_id, $bowler_name, $runs, $is_wicket);
    $stmt_bowler->execute();
    
    // 3. Update the main match score
    $score_field = ($batting_team_select == 'a') ? 'team_a_score' : 'team_b_score';
    $current_score_str = $conn->query("SELECT $score_field FROM community_matches WHERE id = $match_id")->fetch_assoc()[$score_field];
    list($current_runs, $current_wickets) = explode('/', $current_score_str);
    $new_total_runs = (int)$current_runs + $runs;
    $new_total_wickets = (int)$current_wickets + $is_wicket;
    $new_score = "$new_total_runs/$new_total_wickets";
    $conn->query("UPDATE community_matches SET $score_field = '$new_score' WHERE id = $match_id");

    // 4. Check if innings is over
    $total_overs = $conn->query("SELECT total_overs FROM community_matches WHERE id = $match_id")->fetch_assoc()['total_overs'];
    $response['innings_over'] = ($over_number >= $total_overs || $new_total_wickets >= 10);
    if($response['innings_over']) {
        $conn->query("UPDATE community_matches SET status = 'Finished' WHERE id = $match_id");
    }

    // 5. Fetch the final total scores to send back
    $latest_scores = $conn->query("SELECT team_a_score, team_b_score FROM community_matches WHERE id = $match_id")->fetch_assoc();

    // 6. Build the final success response with ALL data
    $response['success'] = true;
    $response['message'] = 'Score updated.';
    $response['team_a_score'] = $latest_scores['team_a_score'];
    $response['team_b_score'] = $latest_scores['team_b_score'];
    $response['over_ball'] = "$over_number.$ball_number";
    $response['commentary'] = $commentary;

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>