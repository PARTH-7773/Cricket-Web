<?php
session_start();
include 'db.php';

// Get the JSON data sent from the JavaScript fetch call
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id']) || empty($data)) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$match_id = intval($data['match_id']);
$team = $data['team']; // 'team_a' or 'team_b'
$action = $data['action'];

// Security check: ensure the logged-in user is the one who created the match
$sql = "SELECT * FROM community_matches WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $match_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Permission denied']);
    exit();
}
$match = $result->fetch_assoc();

// Logic to calculate new score (this is a simplified example)
$score_field = ($team == 'team_a') ? 'team_a_score' : 'team_b_score';
list($runs, $wickets) = explode('/', $match[$score_field]);

if ($action == 'wicket') {
    $wickets++;
} else {
    $runs += intval($action);
}

// Don't let wickets go past 10
if ($wickets > 10) $wickets = 10;

$new_score = "$runs/$wickets";

// Update the database
$update_sql = "UPDATE community_matches SET $score_field = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("si", $new_score, $match_id);
$update_stmt->execute();

// Fetch the latest scores for both teams to send back
$latest_sql = "SELECT team_a_score, team_b_score FROM community_matches WHERE id = ?";
$latest_stmt = $conn->prepare($latest_sql);
$latest_stmt->bind_param("i", $match_id);
$latest_stmt->execute();
$latest_result = $latest_stmt->get_result()->fetch_assoc();

// Send a success response back to the JavaScript
echo json_encode([
    'success' => true,
    'team_a_score' => $latest_result['team_a_score'],
    'team_b_score' => $latest_result['team_b_score']
]);
?>