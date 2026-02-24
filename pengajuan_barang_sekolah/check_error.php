<?php
echo "<h1>PHP Error Log</h1>";
echo "<p>Error log location: " . ini_get('error_log') . "</p>";
echo "<p>Display errors: " . ini_get('display_errors') . "</p>";
echo "<p>Error reporting: " . ini_get('error_reporting') . "</p>";

// Read last 20 lines of error log
$logFile = 'C:/laragon/logs/php_error.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    echo "<h2>Last 20 Errors:</h2>";
    echo "<pre>";
    foreach (array_slice($lines, -20) as $line) {
        echo htmlspecialchars($line) . "<br>";
    }
    echo "</pre>";
} else {
    echo "<p>Error log file not found!</p>";
}
?>