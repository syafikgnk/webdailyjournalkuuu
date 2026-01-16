<?php
session_start();
require "../config.php"; 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
$admin = mysqli_fetch_assoc($query);

if ($admin && $password === $admin['password']) {

    $_SESSION['admin'] = [
        'id'       => $admin['id'],
        'username' => $admin['username']
    ];

    header("Location: dashboard.php");
    exit;
}

header("Location: dashboard.php?error=1");
exit;
