<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['create_tournament'])) {
    $tournament_name = trim($_POST['tournament_name']);
    $user_id = $_SESSION['user_id'];

    if (!empty($tournament_name)) {
        $sql = "INSERT INTO tournaments (name, created_by_user_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $tournament_name, $user_id);
        $stmt->execute();
        
        // Redirect to the page for adding a match
        header("Location: add_match.php?success=tournament_created");
        exit();
    }
}
?>