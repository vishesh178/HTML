<?php
include 'config.php'; // Database connection ($conn)

// Run only if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $fullname   = htmlspecialchars(trim($_POST['fullname']));
    $email      = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password   = trim($_POST['password']);
    $repassword = trim($_POST['repassword']);

    // Validation
    if (empty($fullname) || strlen($fullname) < 3) {
        die("Full Name must be at least 3 characters. <a href='signup.html'>Try Again</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format. <a href='signup.html'>Try Again</a>");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters. <a href='signup.html'>Try Again</a>");
    }

    if ($password !== $repassword) {
        die("Passwords do not match. <a href='signup.html'>Try Again</a>");
    }

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("⚠️ Email already registered. <a href='login.html'>Login here</a>");
    }

    // Insert into DB using prepared statement
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $fullname, $email, $hashed_password);

    if ($stmt->execute()) {
        // Redirect to success page
        header("Location: success.php?name=" . urlencode($fullname));
        exit;
    } else {
        die("Error: " . $stmt->error);
    }
}
?>