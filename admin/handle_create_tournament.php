<?php
session_start();
include '../db.php';

// Security check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

if (isset($_POST['create_tournament'])) {
    $tournament_name = trim($_POST['tournament_name']);
    $user_id = $_SESSION['user_id'];

    if (!empty($tournament_name)) {
        // --- CHECK FOR DUPLICATE NAME ---
        $sql_check = "SELECT id FROM tournaments WHERE name = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $tournament_name);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            // If rows > 0, the name already exists. Redirect with an error.
            header("Location: create_tournament.php?error=nametaken");
            exit();
        }
        $stmt_check->close();
        // --- END OF CHECK ---

        // If no duplicate was found, insert the new tournament
        $sql = "INSERT INTO tournaments (name, created_by_user_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $tournament_name, $user_id);
        
        if ($stmt->execute()) {
            header("Location: add_match.php?success=tournament_created");
            exit();
        }
    }
}
?>