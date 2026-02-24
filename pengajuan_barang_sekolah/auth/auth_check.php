<?php
require_once '../includes/session.php';

if (!isLoggedIn()) {
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}
?>