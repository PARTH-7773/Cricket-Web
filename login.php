<?php
include 'header.php';
?>

<style>
    /* --- Modern Login Form UI --- */
    .form-wrapper {
        max-width: 450px;
        margin: 4rem auto;
        padding: 2.5rem;
        background-color: var(--card-bg-color);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 8px 24px var(--shadow-color);
    }
    .form-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .form-header h2 {
        margin: 0;
        font-size: 1.8rem;
    }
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
        padding: 0.8rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--background-color);
        color: var(--text-color);
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .form-group input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }
    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        border: none;
        border-radius: 8px;
        background-color: var(--primary-color);
        color: white;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .btn-submit:hover {
        background-color: var(--primary-hover);
    }
    .form-footer-text {
        text-align: center;
        margin-top: 1.5rem;
    }
    .form-footer-text a {
        color: var(--primary-color);
        font-weight: 500;
    }
    .error-message, .success-message {
        padding: 10px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 1rem;
    }
    .error-message { color: #dc3545; background-color: rgba(220, 53, 69, 0.1); }
    .success-message { color: #155724; background-color: #d4edda; }
</style>

<div class="form-wrapper">
    <div class="form-header">
        <h2>User Login</h2>
    </div>

    <?php
    if (isset($_GET['success']) && $_GET['success'] == 'registered') {
        echo '<p class="success-message">Registration successful! Please log in.</p>';
    }
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 'invalidcred') echo '<p class="error-message">Invalid email or password.</p>';
    }
    ?>

    <form action="handle_login.php" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" name="login_submit" class="btn-submit">Login</button>
    </form>

    <p class="form-footer-text">Don't have an account? <a href="register.php">Sign up here</a>.</p>
</div>

<?php include 'footer.php'; ?>