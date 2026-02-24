-- Database: pengajuan_barang_sekolah
CREATE DATABASE IF NOT EXISTS pengajuan_barang_sekolah;
USE pengajuan_barang_sekolah;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(50) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('guru', 'kepsek', 'tu') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Pengajuan
CREATE TABLE pengajuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_barang VARCHAR(255) NOT NULL,
    jumlah INT NOT NULL,
    estimasi_harga DECIMAL(10,2) NOT NULL,
    alasan_pembelian TEXT NOT NULL,
    file_bukti VARCHAR(255),
    status ENUM('menunggu', 'disetujui', 'ditolak', 'diproses', 'selesai') DEFAULT 'menunggu',
    alasan_penolakan TEXT,
    catatan_kepsek TEXT,
    tanggal_pengajuan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_disetujui TIMESTAMP NULL,
    tanggal_ditolak TIMESTAMP NULL,
    tanggal_diproses TIMESTAMP NULL,
    tanggal_selesai TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Users
INSERT INTO users (nip, nama, email, password, role) VALUES
('KEPSEK001', 'Kepala Sekolah', 'kepsek@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kepsek'),
('TU001', 'Tata Usaha', 'tu@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tu'),
('GURU001', 'Guru Matematika', 'guru@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru');

-- Password default: password123