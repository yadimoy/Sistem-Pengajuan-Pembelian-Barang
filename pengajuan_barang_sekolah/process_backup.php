<?php
session_start();

// Cek apakah user sudah login sebagai TU
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'tu') {
    header("Location: login.php");
    exit();
}

// Cek apakah tombol backup diklik
if (!isset($_POST['do_backup'])) {
    header("Location: tu/backup.php");
    exit();
}

// Include function backup
require_once 'lib/functions.php';

// Koneksi database
require_once 'config/database.php';

// Set parameter backup
$host = $host;
$user = $user;
$pass = $pass;
$dbname = $dbname;
$backup_dir = 'backup';

// Lakukan backup
$result = backupDatabase($host, $user, $pass, $dbname, $backup_dir);

// Redirect dengan pesan
if ($result['status'] == 'success') {
    $_SESSION['success_message'] = 'Database telah berhasil dibackup - File: ' . $result['filename'];
    header("Location: tu/list_backup.php");
} else {
    $_SESSION['error_message'] = $result['message'];
    header("Location: tu/backup.php");
}
exit();
?>