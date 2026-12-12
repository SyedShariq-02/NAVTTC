<?php
// Auth Guard — Include at top of every dashboard page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header("Location: /Portfolio%20-%20Maker/login.php");
    exit();
}
?>
