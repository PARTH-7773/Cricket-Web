<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../db.php';

// Security Check: Only allow logged-in admins
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    die("Access Denied.");
}

// Check if a match ID was provided in the URL
if (isset($_GET['id'])) {
    $match_id = intval($_GET['id']);

    // Prepare a statement to delete the match from the community_matches table
    // Because of 'ON DELETE CASCADE' in your database, all related records in the
    // 'ball_by_ball' table will also be deleted automatically.
    $sql = "DELETE FROM community_matches WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $match_id);

    if ($stmt->execute()) {
        // Redirect back to the management page with a success message
        header("Location: manage_matches.php?success=deleted");
        exit();
    } else {
        // Handle error
        header("Location: manage_matches.php?error=deletefailed");
        exit();
    }
} else {
    // If no ID was provided, just go back
    header("Location: manage_matches.php");
    exit();
}
