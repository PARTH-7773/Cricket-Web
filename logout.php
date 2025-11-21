<?php
session_start();
session_unset();
session_destroy();

// Check if the 'from' signal was sent from the admin panel
if (isset($_GET['from']) && $_GET['from'] == 'admin') {
    // If yes, redirect to the admin login page
    header("Location: admin/admin_login.php");
} else {
    // Otherwise, redirect to the public homepage
    header("Location: index.php");
}

exit();
?>