<?php
header('Content-Type: application/json');
include 'db.php';

// Fetch the ID and latest scores for all community matches
$sql = "SELECT id, team_a_score, team_b_score FROM community_matches";
$result = $conn->query($sql);

$matches = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $matches[] = $row;
    }
}

// Send the data back as a JSON object
echo json_encode(['success' => true, 'matches' => $matches]);
?>