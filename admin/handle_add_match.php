<?php
// Start the session to access login data
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php';

// Security Check: Only allow logged-in admins
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

if (isset($_POST['add_match'])) {
    // Get data from form
    $tournament_id = intval($_POST['tournament_id']);
    $team_a_id = intval($_POST['team_a_id']);
    $team_b_id = intval($_POST['team_b_id']);
    $total_overs = intval($_POST['total_overs']);
    $match_date = $_POST['match_date'];
    $user_id = $_SESSION['user_id'];

    // Get team names from their IDs
    $team_a_name = $conn->query("SELECT name FROM teams WHERE id = $team_a_id")->fetch_assoc()['name'];
    $team_b_name = $conn->query("SELECT name FROM teams WHERE id = $team_b_id")->fetch_assoc()['name'];
    
    // Set initial scores and status
    $initial_score = '0/0';
    $status = 'Upcoming';

    // Insert new match into the database
    $sql = "INSERT INTO community_matches 
                (tournament_id, user_id, team_a_id, team_a_name, team_b_id, team_b_name, team_a_score, team_b_score, match_date, status, total_overs) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiisssssssi", $tournament_id, $user_id, $team_a_id, $team_a_name, $team_b_id, $team_b_name, $initial_score, $initial_score, $match_date, $status, $total_overs);

    if ($stmt->execute()) {
        header("Location: manage_matches.php?success=added");
    } else {
        header("Location: add_match.php?error=dberror");
    }
    $stmt->close();
    exit();
}
?>