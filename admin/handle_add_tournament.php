<?php
session_start();
include '../db.php';

// Security check: Only admins can perform this action
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

if (isset($_POST['add_tournament'])) {
    $tournament_name = trim($_POST['tournament_name']);
    $user_id = $_SESSION['user_id'];

    if (empty($tournament_name)) {
        header("Location: manage_tournaments.php?error=empty");
        exit();
    }
    
    // Check if tournament name already exists
    $sql_check = "SELECT id FROM tournaments WHERE name = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $tournament_name);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Name already exists, redirect with an error.
        header("Location: manage_tournaments.php?error=nametaken");
        exit();
    }
    $stmt_check->close();

    // Insert new tournament
    $sql_insert = "INSERT INTO tournaments (name, created_by_user_id) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("si", $tournament_name, $user_id);
    
    if ($stmt_insert->execute()) {
        header("Location: manage_tournaments.php?success=added");
    } else {
        header("Location: manage_tournaments.php?error=dberror");
    }
    $stmt_insert->close();
    exit();
}
?>