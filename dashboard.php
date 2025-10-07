<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome, <?= $_SESSION['fullname']; ?>!</h2>
<a href="logout.php">Logout</a>

<?php if($_SESSION['role']=='admin'): ?>
<h3>Admin Panel</h3>
<ul>
    <li><a href="admin/users.php">Manage Users</a></li>
    <li><a href="admin/students.php">Manage Students</a></li>
    <li><a href="admin/events.php">Manage Events</a></li>
</ul>
<?php endif; ?>
</body>
</html>
