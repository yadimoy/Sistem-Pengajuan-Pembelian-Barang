<?php
require_once 'config/config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function checkRole($allowedRoles) {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/auth/login');
        exit;
    }
    
    $userRole = $_SESSION['role'] ?? '';
    if (!in_array($userRole, $allowedRoles)) {
        header('Location: ' . APP_URL . '/errors/404.php');
        exit;
    }
}

function getUserData() {
    return [
        'id' => $_SESSION['user_id'] ?? 0,
        'nama' => $_SESSION['nama'] ?? '',
        'role' => $_SESSION['role'] ?? '',
        'nip' => $_SESSION['nip'] ?? ''
    ];
}
?>