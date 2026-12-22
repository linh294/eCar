<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login_user'])) {
    header("Location: /login/index.php");
    exit;
}

$login_session = $_SESSION['login_user'];
?>