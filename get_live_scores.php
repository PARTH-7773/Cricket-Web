<?php
include 'db.php';

// Fetch all community matches
$sql = "SELECT id, team_a_score, team_b_score FROM community_matches";
$result = $conn->query($sql);

$scores = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $scores[] = $row;
    }
}

// Send the data back as a JSON object
header('Content-Type: application/json');
echo json_encode(['success' => true, 'scores' => $scores]);
?>