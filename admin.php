<?php
// Start session (not required for access, just in case we expand later)
session_start();

// Database connection
$host = "localhost";
$user = "root";      // your DB username
$pass = "";          // your DB password
$db   = "decor_district";  // your DB name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Handle Delete Request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin.php");
    exit();
}

// Fetch Users
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Decor District</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f7f9fc;
    }
    header {
      background: #fff;
      border-bottom: 2px solid #ddd;
      padding: 10px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    header img {
      height: 40px;
    }
    nav a {
      margin-left: 15px;
      text-decoration: none;
      background: #2d7ff9;
      color: white;
      padding: 8px 15px;
      border-radius: 6px;
      font-size: 14px;
    }
    nav a:hover {
      background: #1b5fcc;
    }
    h2 {
      text-align: center;
      margin: 30px 0;
      font-size: 28px;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }
    th {
      background: #2c3e50;
      color: white;
    }
    tr:hover {
      background: #f4f6f8;
    }
    .role {
      padding: 6px 12px;
      border-radius: 15px;
      font-size: 13px;
      font-weight: bold;
      display: inline-block;
    }
    .role.user {
      background: #e1f5e1;
      color: #27ae60;
    }
    .role.admin {
      background: #ffe5e5;
      color: #e74c3c;
    }
    .delete-btn {
      background: #e74c3c;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
    }
    .delete-btn:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <img src="logo.png" alt="Decor District Logo">
    <nav>
      <a href="index.php">Home</a>
      <a href="products.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="support.php">Support</a>
      <a href="faq.php">FAQ</a>
      <a href="login.php">Login/Sign Up</a>
    </nav>
  </header>

  <h2>ADMIN DASHBOARD</h2>

  <!-- User Table -->
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td>
          <span class="role <?php echo strtolower($row['role']); ?>">
            <?php echo ucfirst($row['role']); ?>
          </span>
        </td>
        <td>
          <a href="admin.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this user?');">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

</body>
</html>
