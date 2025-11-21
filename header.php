<?php
// This check prevents the "session already active" notice.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CricPulse - Your Cricket Hub</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="nav-logo">🏏CricPulse
                <!-- <img src="image/ex-logo.png" alt="CricPulse Logo" style="height: 40px; vertical-align: middle;"> -->
            </a>
            <ul class="nav-menu">
                <li class="nav-item"><a href="index.php" class="nav-link">Live Scores</a></li>
                <li class="nav-item"><a href="community.php" class="nav-link">Community</a></li>
                <!-- <li class="nav-item"><a href="#" class="nav-link">Fixtures</a></li> -->
            </ul>
            <div class="nav-actions">
                <button id="theme-toggle" class="theme-toggle-btn">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon"></i>
                </button>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>

            </div>
        </div>
    </nav>
</header>

<main>
    <div class="container">