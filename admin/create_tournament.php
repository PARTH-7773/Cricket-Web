<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Tournament - CruPulse Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        <?php include 'admin_style.css'; ?>
    </style>
    <style>
        /* Additional styles for form elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <?php include 'admin_sidebar.php'; ?>
        <main class="admin-main-content">
            <header class="admin-header">
                <main class="admin-main-content">
                    <header class="admin-header">
                        <!-- <h1>Create New Tournament</h1> -->
                    </header>

                    <?php
                    // ADD THIS BLOCK TO SHOW THE ERROR
                    if (isset($_GET['error']) && $_GET['error'] == 'nametaken') {
                        echo '<p style="color:var(--admin-secondary); margin-bottom:1rem;">Error: A tournament with this name already exists.</p>';
                    }
                    ?>

                    <div class="admin-card">
                        <form action="handle_create_tournament.php" method="post">
                    
                            <h1>Create New Tournament</h1>
            </header>
            <div class="admin-card">
                <form action="handle_create_tournament.php" method="post">
                    <div class="form-group">
                        <label for="tournament_name">Tournament Name</label>
                        <input type="text" id="tournament_name" name="tournament_name" required>
                    </div>
                    <button type="submit" name="create_tournament" class="btn-primary" style="border:none;cursor:pointer;font-size:1rem;padding:10px 20px;border-radius:8px;">Create Tournament</button>
                </form>
            </div>
        </main>
    </div>
</body>

</html>