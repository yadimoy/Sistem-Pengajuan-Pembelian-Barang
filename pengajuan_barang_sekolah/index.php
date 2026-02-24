<?php
// 🔴 AKTIFKAN ERROR DISPLAY UNTUK DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once 'config/config.php';

// Get URL dari .htaccess
$url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';

// Remove trailing slash
$url = rtrim($url, '/');

// Sanitize URL
$url = filter_var($url, FILTER_SANITIZE_URL);

// Parse URL menjadi array
$urlParts = explode('/', $url);

// Default controller and method
$controller = 'Auth';
$method = 'login';
$params = [];

// Handle root/home redirect
if ($url === '' || $url === 'home' || $url === 'index') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . APP_URL . '/auth/login');
    } else {
        // Redirect based on role
        $role = $_SESSION['role'] ?? '';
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
    }
    exit;
}

// Extract controller dari URL (first segment)
if (!empty($urlParts[0])) {
    $controller = ucfirst($urlParts[0]);
}

// Special case: 'auth' should map to 'AuthController'
if ($controller === 'Auth') {
    $controller = 'AuthController';
} else {
    // For other controllers, append 'Controller' suffix
    $controller .= 'Controller';
}

// Extract method dari URL (second segment)
if (isset($urlParts[1]) && !empty($urlParts[1])) {
    $method = $urlParts[1];
} else {
    // Default method if not specified
    if ($controller === 'AuthController') {
        $method = 'login';
    } else {
        $method = 'dashboard'; // Most controllers have dashboard as default
    }
}

// Extract parameters (remaining segments)
if (count($urlParts) > 2) {
    $params = array_slice($urlParts, 2);
}

// Load controller file
$controllerFile = "controllers/{$controller}.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClassName = $controller;
    
    if (class_exists($controllerClassName)) {
        $controllerObj = new $controllerClassName();
        
        if (method_exists($controllerObj, $method)) {
            call_user_func_array([$controllerObj, $method], $params);
        } else {
            // Method not found
            http_response_code(404);
            echo "<h1>404 - Method Not Found</h1>";
            echo "<p>Method '{$method}' tidak ditemukan di controller '{$controller}'</p>";
            echo "<p><a href='" . APP_URL . "/guru/dashboard'>Kembali ke Dashboard</a></p>";
        }
    } else {
        http_response_code(404);
        echo "<h1>404 - Class Not Found</h1>";
        echo "<p>Class '{$controllerClassName}' tidak ditemukan di file '{$controllerFile}'</p>";
    }
} else {
    http_response_code(404);
    echo "<h1>404 - Controller Not Found</h1>";
    echo "<p>Controller file tidak ditemukan: '{$controllerFile}'</p>";
    echo "<p>URL: " . htmlspecialchars($url) . "</p>";
    echo "<p>Controller: " . htmlspecialchars($controller) . "</p>";
    echo "<p>Method: " . htmlspecialchars($method) . "</p>";
}
?>