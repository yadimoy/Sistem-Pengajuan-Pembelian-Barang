<?php
// Konfigurasi Aplikasi
define('APP_NAME', 'Sistem Pengajuan Barang Sekolah');
define('APP_URL', 'http://localhost/pengajuan_barang_sekolah');
define('APP_VERSION', '1.0.0');

// Session Configuration - HARUS sebelum session_start()
ini_set('session.gc_maxlifetime', 3600);
session_set_cookie_params(3600);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (non-production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>