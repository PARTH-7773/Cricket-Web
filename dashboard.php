<?php 
// session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect to the live score page (homepage)
    header("Location: index.php");
    exit();;
}
// CORRECTED PATH: No 'includes/' folder
include 'header.php'; 
?>

<div class="page-content" style="padding: 2rem 0;">
    <h1>Welcome to your Dashboard, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>This is your personal space. More features coming soon.</p>
</div>

<?php 
// CORRECTED PATH: No 'includes/' folder
include 'footer.php'; 
?>