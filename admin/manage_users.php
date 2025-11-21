<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include '../db.php';
// ... (security checks) ...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users - Admin</title>
    <style><?php include 'admin_style.css'; ?></style>
</head>
<body>
<div class="admin-wrapper">
    <?php include 'admin_sidebar.php'; ?>
    <main class="admin-main-content">
        <header class="admin-header"><h1>Manage Users</h1></header>
        <div class="admin-card">
            <h2>All Registered Users</h2>
            <table class="content-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users ORDER BY id DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($user = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td>
                                <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="action-link-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                            </td>
                        </tr>
                    <?php } } else { echo "<tr><td colspan='5'>No users found.</td></tr>"; } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>