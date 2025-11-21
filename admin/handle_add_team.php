<?php
session_start();
include '../db.php';
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

if (isset($_POST['add_team'])) {
    $team_name = trim($_POST['team_name']);
    $player_names_str = trim($_POST['players']);

    // 1. Insert the new team and get its ID
    $sql_team = "INSERT INTO teams (name) VALUES (?)";
    $stmt_team = $conn->prepare($sql_team);
    $stmt_team->bind_param("s", $team_name);
    $stmt_team->execute();
    $new_team_id = $conn->insert_id;

    // 2. Process and insert the players
    $player_names = explode("\n", str_replace("\r", "", $player_names_str));
    $sql_player = "INSERT INTO players (name, team_id) VALUES (?, ?)";
    $stmt_player = $conn->prepare($sql_player);

    foreach ($player_names as $player_name) {
        if (!empty(trim($player_name))) {
            $stmt_player->bind_param("si", trim($player_name), $new_team_id);
            $stmt_player->execute();
        }
    }
    
    header("Location: manage_teams.php?success=added");
    exit();
}
?>