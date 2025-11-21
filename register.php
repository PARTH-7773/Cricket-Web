<?php 
include 'header.php'; 
?>

<style>
    /* These styles are similar to the login form for consistency */
    .form-container {
        max-width: 450px;
        margin: 3rem auto;
        padding: 2rem;
        background-color: var(--card-bg-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px var(--shadow-color);
    }
    .form-container h2 {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
    }
    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--background-color);
        color: var(--text-color);
    }
    .btn-submit {
        width: 100%;
        padding: 0.75rem;
        border: none;
        border-radius: 8px;
        background-color: var(--primary-color);
        color: white;
        font-size: 1rem;
        cursor: pointer;
    }
    .form-footer-text {
        text-align: center;
        margin-top: 1rem;
    }
    .error-message {
        color: #dc3545;
        margin-bottom: 1rem;
        text-align: center;
        background-color: rgba(220, 53, 69, 0.1);
        padding: 10px;
        border-radius: 8px;
    }
</style>

<div class="form-container">
    <h2>Create an Account</h2>

    <?php
    // Display error messages from the URL
    if (isset($_GET['error'])) {
        $error = $_GET['error'];
        if ($error == 'emptyfields') echo '<p class="error-message">Please fill in all fields.</p>';
        elseif ($error == 'invalidemail') echo '<p class="error-message">Please enter a valid email.</p>';
        elseif ($error == 'passwordcheck') echo '<p class="error-message">Your passwords do not match.</p>';
        elseif ($error == 'emailtaken') echo '<p class="error-message">This email is already registered.</p>';
    }
    ?>

    <form action="handle_register.php" method="post">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" name="register_submit" class="btn-submit">Sign Up</button>
    </form>

    <p class="form-footer-text">Already have an account? <a href="login.php">Login here</a>.</p>
</div>

<?php include 'footer.php'; ?>