<?php
session_start();

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pengajuan_barang_sekolah');

// Koneksi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("❌ Koneksi gagal: " . $conn->connect_error);
}

echo "<!DOCTYPE html>
<html>
<head>
    <title>Debug Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 20px auto; padding: 20px; }
        .box { background: #f5f5f5; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .success { background: #d4edda; border-left: 5px solid #28a745; }
        .error { background: #f8d7da; border-left: 5px solid #dc3545; }
        .warning { background: #fff3cd; border-left: 5px solid #ffc107; }
        .info { background: #d1ecf1; border-left: 5px solid #17a2b8; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #4CAF50; color: white; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🔍 DEBUG LOGIN SYSTEM - Sistem Pengajuan Barang Sekolah</h1>
    <hr>";

// ================================================
// 1. Tampilkan SEMUA user di database
// ================================================
echo "<div class='box info'><h2>📋 Data SEMUA User di Database:</h2>";
$sql = "SELECT id, nip, nama, email, role, password, created_at FROM users ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>
        <tr><th>ID</th><th>NIP</th><th>Nama</th><th>Email</th><th>Role</th><th>Password (First 30 chars)</th><th>Created</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td><strong>" . $row["id"] . "</strong></td>
            <td>" . $row["nip"] . "</td>
            <td>" . $row["nama"] . "</td>
            <td>" . $row["email"] . "</td>
            <td><span style='background: #FFC107; padding: 3px 8px; border-radius: 3px;'>" . $row["role"] . "</span></td>
            <td><code>" . substr($row["password"], 0, 30) . "...</code></td>
            <td>" . $row["created_at"] . "</td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "<p><strong>⚠️ Tidak ada data user!</strong></p>";
}
echo "</div>";

// ================================================
// 2. Test login dengan NIP & Password spesifik
// ================================================
echo "<div class='box'><h2>🧪 Test Login dengan NIP & Password:</h2>";

// Data test
$test_nip = '198502022005012001';
$test_password = 'password123';

echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>
    <h3>Input Login:</h3>
    <p><strong>NIP:</strong> <code>$test_nip</code></p>
    <p><strong>Password:</strong> <code>$test_password</code></p>
</div>";

// Query user
$stmt = $conn->prepare("SELECT id, nip, nama, role, password FROM users WHERE nip = ?");
$stmt->bind_param("s", $test_nip);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<div class='box success'>
        <h3>✅ User Ditemukan!</h3>
        <p><strong>ID:</strong> " . $user['id'] . "</p>
        <p><strong>Nama:</strong> " . $user['nama'] . "</p>
        <p><strong>Role:</strong> " . $user['role'] . "</p>
        <p><strong>Password di Database:</strong></p>
        <p><code style='display: block; background: white; padding: 10px; word-break: break-all;'>" . $user['password'] . "</code></p>
    </div>";
    
    // Test password_verify
    if (password_verify($test_password, $user['password'])) {
        echo "<div class='box success'>
            <h3>✅ PASSWORD COCOK!</h3>
            <p>Function <code>password_verify()</code> mengembalikan <strong>TRUE</strong></p>
            <p><strong>Anda SEHARUSNYA bisa login dengan:</strong></p>
            <ul>
                <li>NIP: <code>$test_nip</code></li>
                <li>Password: <code>$test_password</code></li>
            </ul>
        </div>";
        
        // Set session untuk test
        echo "<div class='box info'>
            <h3>🧪 Test Set Session:</h3>";
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nip'] = $user['nip'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        echo "<p>Session berhasil diset:</p>
            <ul>
                <li>user_id: " . $_SESSION['user_id'] . "</li>
                <li>nip: " . $_SESSION['nip'] . "</li>
                <li>nama: " . $_SESSION['nama'] . "</li>
                <li>role: " . $_SESSION['role'] . "</li>
            </ul>
            <p><a href='index.php?url=tu/dashboard' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>➡️ Coba Akses Dashboard TU</a></p>
        </div>";
    } else {
        echo "<div class='box error'>
            <h3>❌ PASSWORD TIDAK COCOK!</h3>
            <p>Function <code>password_verify()</code> mengembalikan <strong>FALSE</strong></p>
            <p><strong>Solusi:</strong> Update password user ini dengan query berikut:</p>
            <div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0; font-family: monospace;'>
                UPDATE users SET password = PASSWORD_HASH('password123', PASSWORD_DEFAULT) WHERE id = " . $user['id'] . ";
                <br><br>
                -- ATAU pakai hash bcrypt langsung:
                <br>
                UPDATE users SET password = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE id = " . $user['id'] . ";
            </div>
        </div>";
        
        // Generate hash baru
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "<div class='box warning'>
            <h4>🔐 Hash Baru untuk Password '$test_password':</h4>
            <p><code style='display: block; background: white; padding: 10px; word-break: break-all;'>" . $new_hash . "</code></p>
            <p>Copy hash di atas dan jalankan query UPDATE di phpMyAdmin</p>
        </div>";
    }
} else {
    echo "<div class='box error'>
        <h3>❌ User Tidak Ditemukan!</h3>
        <p>NIP <code>$test_nip</code> tidak ada di database.</p>
        <p><strong>Solusi:</strong> Insert user baru dengan query:</p>
        <div style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0; font-family: monospace;'>
            INSERT INTO users (nip, nama, email, password, role, created_at) VALUES<br>
            ('198502022005012001', 'Siti Rahayu', 'tu1@sekolah.com', PASSWORD_HASH('password123', PASSWORD_DEFAULT), 'tu', NOW());
        </div>
    </div>";
}

echo "<hr>
    <p><a href='index.php?url=auth/login' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>← Kembali ke Login</a></p>
</body>
</html>";

$conn->close();
?>