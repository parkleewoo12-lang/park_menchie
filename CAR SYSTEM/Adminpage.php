<?php
session_start();

// Example authentication check (replace with your own logic)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page if not authenticated
    header('Location: login.php');
    exit;
}
?>
