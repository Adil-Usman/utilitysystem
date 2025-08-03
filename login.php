<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === 'zahid' && $password === 'zahid955') {
    // Redirect to dashboard or protected page
    header("Location: dashboard.php");
    exit;
} else {
    // Redirect back with error
    header("Location: login.html?error=1");
    exit;
}
