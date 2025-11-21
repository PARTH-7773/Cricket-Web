<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_match'])) {
    // Get data from form
    $tournament_id = $_POST['tournament_id'];
    $user_id = $_SESSION['user_id'];
    $team_a_name = $_POST['team_a_name'];
    $team_a_score = $_POST['team_a_score'];
    $team_b_name = $_POST['team_b_name'];
    $team_b_score = $_POST['team_b_score'];
    $result_summary = $_POST['result_summary'];

    // Basic validation
    if (empty($tournament_id) || empty($team_a_name) || empty($team_a_score) || empty($team_b_name) || empty($team_b_score)) {
        header("Location: add_match.php?error=emptyfields");
        exit();
    }

    $sql = "INSERT INTO community_matches (tournament_id, user_id, team_a_name, team_a_score, team_b_name, team_b_score, result_summary) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssss", $tournament_id, $user_id, $team_a_name, $team_a_score, $team_b_name, $team_b_score, $result_summary);

    if ($stmt->execute()) {
        // Get the ID of the new match we just created
        $new_match_id = $conn->insert_id;
        // Redirect to the new live scoring page with the match ID
        header("Location: score_match.php?id=" . $new_match_id);
    } else {
        header("Location: add_match.php?error=dberror");
        exit();
    }
}
