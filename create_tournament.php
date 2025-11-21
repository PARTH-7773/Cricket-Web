<?php
session_start();
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';
?>

<style>
    /* Additional styles for form elements */

    :root {
        --pure-white: #fff;
        --admin-bg: #1a1a2e;
        --admin-surface: #16213e;
        --admin-primary: #0f3460;
        --admin-secondary: #e94560;
        --admin-text: #363434ff;
        --admin-text-muted: #a7a9be;
        --admin-border: #2a3b5a;
        --font-family: 'Roboto', sans-serif;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        font-size: 1.5rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.8rem;
        border-radius: 8px;
        border: 1px solid var(--admin-border);
        background-color: #121212;
        color: var(--pure-white);
        font-size: 1rem;
    }
    #form-group{
        background:var(--admin-surface);
        padding: 1.5rem;
        border-radius: 1rem;
        text-align: center;
         margin: 2rem 0 5rem 0;
    }

    .form-container{
        background: #1e1e1e;
        padding: 5rem;
        border-radius: 1rem;
        text-align: center;
        font-family: bold;
       
    }

    .form-container .btn-submit{
        font-size: 1rem;
        cursor: pointer;
        border: none;
        border-radius:8px;
        background:var(--admin-secondary);
        color:white;
        padding:10px 20px;
    }
     .tournament_name:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }

</style>

<h2 id="form-group">🏏 Create a New Tournament</h2>
<div class="form-container" style="max-width: 500px; margin: 2rem auto;">
    <form action="handle_tournament.php" method="post">
        <div class="form-group">
            <label for="tournament_name" style="margin-bottom: 1rem;">Tournament Name :</label>
            <input type="text" class="tournament_name" name="tournament_name" required>
        </div>
        <button type="submit" name="create_tournament" class="btn-submit" >Create Tournament</button>
        <!-- style="border:none;cursor:pointer;font-size:1rem;padding:10px 20px;border-radius:8px; background:var(--admin-secondary); color:white" -->
    </form>
</div>

<?php include 'footer.php'; ?>