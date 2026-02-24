<?php
require_once 'config/config.php';

echo "<h1>Test Routing</h1>";
echo "<p>APP_URL: " . APP_URL . "</p>";
echo "<p>Session status: " . session_status() . "</p>";
echo "<p>Session ID: " . session_id() . "</p>";

if (isset($_SESSION['user_id'])) {
    echo "<p>✅ User logged in: " . $_SESSION['nama'] . "</p>";
    echo "<p>Role: " . $_SESSION['role'] . "</p>";
} else {
    echo "<p>❌ Not logged in</p>";
}
?>