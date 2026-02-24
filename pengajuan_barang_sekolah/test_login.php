<?php
// test_login.php - Debug Tool untuk Login

// Koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pengajuan_barang_sekolah';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("<h2 style='color:red'>❌ Koneksi database gagal: " . $conn->connect_error . "</h2>");
}

echo "<h1 style='color:blue;'>🔍 DEBUG LOGIN SYSTEM</h1>";
echo "<hr>";

// ================================================
// 1. Tampilkan semua user di database
// ================================================
echo "<h2>📋 Data Semua User di Database:</h2>";
$sql = "SELECT id, nip, nama, email, role, password, created_at FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background-color: #4CAF50; color: white;'>";
    echo "<th>ID</th><th>NIP</th><th>Nama</th><th>Email</th><th>Role</th><th>Password (Hash)</th><th>Created</th>";
    echo "</tr>";
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td><strong>" . $row["nip"] . "</strong></td>";
        echo "<td>" . $row["nama"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td><span style='background-color: #FFC107; padding: 3px 8px; border-radius: 3px;'>" . $row["role"] . "</span></td>";
        echo "<td><code style='background-color: #f4f4f4; padding: 3px 8px;'>" . $row["password"] . "</code></td>";
        echo "<td>" . $row["created_at"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'><strong>⚠️ Tidak ada data user di database!</strong></p>";
}

echo "<hr>";

// ================================================
// 2. Test login dengan NIP dan password
// ================================================
echo "<h2>🧪 Test Login Manual:</h2>";

// Ganti NIP dan password yang mau di-test di sini
$test_nip = '198502022005012001'; // NIP TU
$test_password = 'password123';     // Password yang diinput

echo "<div style='background-color: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>Input Login:</h3>";
echo "<p><strong>NIP:</strong> " . $test_nip . "</p>";
echo "<p><strong>Password:</strong> " . $test_password . "</p>";
echo "</div>";

// Query user berdasarkan NIP
$stmt = $conn->prepare("SELECT id, nip, nama, role, password FROM users WHERE nip = ?");
$stmt->bind_param("s", $test_nip);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    echo "<div style='background-color: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: green;'>✓ User Ditemukan!</h3>";
    echo "<p><strong>Nama:</strong> " . $user['nama'] . "</p>";
    echo "<p><strong>Role:</strong> " . $user['role'] . "</p>";
    echo "<p><strong>Password di Database:</strong> <code>" . $user['password'] . "</code></p>";
    echo "<p><strong>Password yang Diinput:</strong> <code>" . $test_password . "</code></p>";
    echo "</div>";
    
    // Cek apakah password cocok (plain text)
    if ($user['password'] === $test_password) {
        echo "<div style='background-color: #4CAF50; color: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>✅ PASSWORD COCOK (Plain Text)</h3>";
        echo "<p>Sistem kamu menggunakan password <strong>PLAIN TEXT</strong> (tanpa hash)</p>";
        echo "</div>";
    } 
    // Cek apakah password cocok (MD5)
    elseif ($user['password'] === md5($test_password)) {
        echo "<div style='background-color: #4CAF50; color: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>✅ PASSWORD COCOK (MD5 Hash)</h3>";
        echo "<p>Sistem kamu menggunakan password <strong>MD5</strong></p>";
        echo "<p>MD5 hash dari '" . $test_password . "': <code>" . md5($test_password) . "</code></p>";
        echo "</div>";
    }
    // Password tidak cocok
    else {
        echo "<div style='background-color: #f44336; color: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3>❌ PASSWORD TIDAK COCOK</h3>";
        echo "<p>Password di database tidak sama dengan input.</p>";
        echo "<p>MD5 dari input: <code>" . md5($test_password) . "</code></p>";
        echo "</div>";
        
        // Berikan solusi
        echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>💡 Solusi:</h4>";
        echo "<p>Update password user ini dengan query berikut:</p>";
        echo "<p style='background-color: #f8f9fa; padding: 10px; border-radius: 3px; font-family: monospace;'>";
        echo "UPDATE users SET password = '" . $test_password . "' WHERE nip = '" . $test_nip . "';";
        echo "<br><br>-- ATAU jika pakai MD5:<br>";
        echo "UPDATE users SET password = MD5('" . $test_password . "') WHERE nip = '" . $test_nip . "';";
        echo "</p>";
        echo "</div>";
    }
} else {
    echo "<div style='background-color: #f44336; color: white; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>❌ User Tidak Ditemukan!</h3>";
    echo "<p>NIP <strong>" . $test_nip . "</strong> tidak ada di database.</p>";
    echo "</div>";
    
    // Berikan solusi insert
    echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h4>💡 Solusi - Insert User Baru:</h4>";
    echo "<p style='background-color: #f8f9fa; padding: 10px; border-radius: 3px; font-family: monospace;'>";
    echo "INSERT INTO users (nip, nama, email, password, role, created_at) VALUES<br>";
    echo "('198502022005012001', 'Siti Rahayu', 'tu1@sekolah.com', 'password123', 'tu', NOW());";
    echo "</p>";
    echo "</div>";
}

$conn->close();

echo "<hr>";
echo "<p><a href='login.php' style='background-color: #2196F3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>← Kembali ke Login</a></p>";
?>