# Sistem Pengajuan Pembelian Barang Sekolah

Sistem berbasis web untuk mengelola pengajuan pembelian barang di lingkungan sekolah dengan alur workflow yang terstruktur.

## 🎯 Fitur Utama

### Aktor Sistem
- **Guru/Staff**: Mengajukan pembelian barang
- **Kepala Sekolah**: Menyetujui/menolak pengajuan
- **Tata Usaha**: Memproses pembelian barang yang disetujui

### Alur Kerja
1. Guru mengajukan pembelian barang
2. Kepala Sekolah mereview dan memberikan keputusan
3. Jika disetujui → TU memproses pembelian
4. Setelah barang dibeli → status menjadi selesai

## 📋 Instalasi

### Prasyarat
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)
- Laragon (opsional)

### Langkah Instalasi

1. **Clone atau Extract Project**
   ```bash
   cd laragon/www
   git clone <repository-url> pengajuan_barang_sekolah