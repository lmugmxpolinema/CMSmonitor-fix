<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Check if session has expired (24 hours)
if (time() - $_SESSION['login_time'] > 86400) { // 86400 seconds = 24 hours
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
