<?php
class HomeController {
    public function index() {
        // Redirect ke login jika belum login
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . APP_URL . '/auth/login');
            exit;
        }
        
        // Redirect berdasarkan role
        $role = $_SESSION['role'];
        switch ($role) {
            case 'guru':
                header('Location: ' . APP_URL . '/guru/dashboard');
                break;
            case 'kepsek':
                header('Location: ' . APP_URL . '/kepsek/dashboard');
                break;
            case 'tu':
                header('Location: ' . APP_URL . '/tu/dashboard');
                break;
            default:
                header('Location: ' . APP_URL . '/auth/login');
        }
        exit;
    }
}
?>