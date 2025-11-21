<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

if (isset($_POST['add_player'])) {
    $player_name = trim($_POST['player_name']);
    $team_id = intval($_POST['team_id']);

    $sql = "INSERT INTO players (name, team_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $player_name, $team_id);
    $stmt->execute();
    
    header("Location: manage_players.php?success=player_added");
    exit();
}
?>