<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$current = $_POST['current_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if ($new !== $confirm) {
    die("New password and confirm password do not match");
}

// Get existing password
$result = mysqli_query($conn, "SELECT password FROM users WHERE id='$userId'");
$row = mysqli_fetch_assoc($result);

if (!password_verify($current, $row['password'])) {
    die("Current password is incorrect");
}

// Update password
$newHash = password_hash($new, PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE users SET password='$newHash' WHERE id='$userId'");

// Optional: logout after password change
session_destroy();
header("Location: ../index.php?password=changed");
exit;
