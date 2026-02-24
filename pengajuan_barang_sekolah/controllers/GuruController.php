<?php
require_once 'models/Pengajuan.php';

class GuruController {
    private $pengajuanModel;
    
    public function __construct() {
        require_once 'includes/session.php';
        checkRole(['guru']);
        $this->pengajuanModel = new Pengajuan();
    }
    
    // ✅ METHOD DASHBOARD
    public function dashboard() {
        $userData = getUserData();
        $pengajuanModel = $this->pengajuanModel;
        
        $totalPengajuan = $pengajuanModel->countByUser($userData['id']);
        $pending = $pengajuanModel->countByUserStatus($userData['id'], 'menunggu');
        $disetujui = $pengajuanModel->countByUserStatus($userData['id'], 'disetujui');
        $ditolak = $pengajuanModel->countByUserStatus($userData['id'], 'ditolak');
        $diproses = $pengajuanModel->countByUserStatus($userData['id'], 'diproses');
        $selesai = $pengajuanModel->countByUserStatus($userData['id'], 'selesai');
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/guru/dashboard.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD DAFTAR PENGAJUAN
    public function pengajuan() {
        $userData = getUserData();
        $pengajuan = $this->pengajuanModel->getByUser($userData['id']);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/guru/pengajuan_list.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD FORM TAMBAH PENGAJUAN
    public function pengajuan_tambah() {
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/guru/pengajuan_tambah.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD SIMPAN PENGAJUAN
    public function pengajuan_simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userData = getUserData();
            
            // Handle file upload
            $file_bukti = null;
            if (isset($_FILES['file_bukti']) && $_FILES['file_bukti']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/bukti_pengajuan/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = pathinfo($_FILES['file_bukti']['name'], PATHINFO_EXTENSION);
                $fileName = 'bukti_' . time() . '_' . uniqid() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['file_bukti']['tmp_name'], $filePath)) {
                    $file_bukti = $fileName;
                }
            }
            
            $data = [
                'user_id' => $userData['id'],
                'nama_barang' => $_POST['nama_barang'],
                'jumlah' => $_POST['jumlah'],
                'estimasi_harga' => $_POST['estimasi_harga'],
                'alasan_pembelian' => $_POST['alasan_pembelian'],
                'file_bukti' => $file_bukti
            ];
            
            $result = $this->pengajuanModel->create($data);
            
            if ($result) {
                $_SESSION['success_message'] = 'Pengajuan berhasil disimpan!';
            } else {
                $_SESSION['error_message'] = 'Gagal menyimpan pengajuan!';
            }
            
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
    }
    
    // ✅ METHOD DETAIL PENGAJUAN
    public function pengajuan_detail($id) {
        $pengajuan = $this->pengajuanModel->getById($id);
        
        if (!$pengajuan) {
            $_SESSION['error_message'] = 'Pengajuan tidak ditemukan!';
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/guru/pengajuan_detail.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD FORM EDIT PENGAJUAN
    public function pengajuan_edit($id) {
        $pengajuan = $this->pengajuanModel->getById($id);
        
        // Cek apakah pengajuan milik user yang login
        $userData = getUserData();
        if ($pengajuan['user_id'] != $userData['id']) {
            $_SESSION['error_message'] = 'Anda tidak memiliki akses ke pengajuan ini!';
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
        
        // Cek apakah status masih 'menunggu'
        if ($pengajuan['status'] !== 'menunggu') {
            $_SESSION['error_message'] = 'Pengajuan sudah diproses, tidak dapat diedit!';
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/guru/pengajuan_edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD UPDATE PENGAJUAN
    public function pengajuan_update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['pengajuan_id'];
            $userData = getUserData();
            
            // Cek ownership
            $pengajuanLama = $this->pengajuanModel->getById($id);
            if ($pengajuanLama['user_id'] != $userData['id']) {
                $_SESSION['error_message'] = 'Anda tidak memiliki akses!';
                header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
                exit;
            }
            
            // Cek status
            if ($pengajuanLama['status'] !== 'menunggu') {
                $_SESSION['error_message'] = 'Pengajuan sudah diproses, tidak dapat diedit!';
                header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
                exit;
            }
            
            // Handle file upload (jika ada file baru)
            $file_bukti = $pengajuanLama['file_bukti'];
            
            if (isset($_FILES['file_bukti']) && $_FILES['file_bukti']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/bukti_pengajuan/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                if (!empty($pengajuanLama['file_bukti']) && file_exists($uploadDir . $pengajuanLama['file_bukti'])) {
                    unlink($uploadDir . $pengajuanLama['file_bukti']);
                }
                
                $fileExtension = pathinfo($_FILES['file_bukti']['name'], PATHINFO_EXTENSION);
                $fileName = 'bukti_' . time() . '_' . uniqid() . '.' . $fileExtension;
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['file_bukti']['tmp_name'], $filePath)) {
                    $file_bukti = $fileName;
                }
            }
            
            $data = [
                'nama_barang' => $_POST['nama_barang'],
                'jumlah' => $_POST['jumlah'],
                'estimasi_harga' => $_POST['estimasi_harga'],
                'alasan_pembelian' => $_POST['alasan_pembelian'],
                'file_bukti' => $file_bukti
            ];
            
            $result = $this->pengajuanModel->update($id, $data);
            
            if ($result) {
                $_SESSION['success_message'] = 'Pengajuan berhasil diupdate!';
            } else {
                $_SESSION['error_message'] = 'Gagal mengupdate pengajuan!';
            }
            
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
    }
    
    // ✅ METHOD BARU: DELETE PENGAJUAN - SUDAH DIPERBAIKI (TIDAK AKSES PRIVATE PROPERTY)
    public function pengajuan_delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['pengajuan_id'];
            $userData = getUserData();
            
            // Cek apakah pengajuan ada
            $pengajuan = $this->pengajuanModel->getById($id);
            if (!$pengajuan) {
                $_SESSION['error_message'] = 'Pengajuan tidak ditemukan!';
                header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
                exit;
            }
            
            // Cek ownership - pastikan pengajuan milik user yang login
            if ($pengajuan['user_id'] != $userData['id']) {
                $_SESSION['error_message'] = 'Anda tidak memiliki akses untuk menghapus pengajuan ini!';
                header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
                exit;
            }
            
            // Cek status - hanya bisa hapus jika status "menunggu"
            if ($pengajuan['status'] !== 'menunggu') {
                $_SESSION['error_message'] = 'Pengajuan sudah diproses, tidak dapat dihapus!';
                header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
                exit;
            }
            
            // Delete file bukti jika ada
            if (!empty($pengajuan['file_bukti'])) {
                $filePath = 'uploads/bukti_pengajuan/' . $pengajuan['file_bukti'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            
            // ✅ GUNAKAN METHOD MODEL UNTUK DELETE (BUKAN AKSES PRIVATE PROPERTY)
            $result = $this->pengajuanModel->delete($id);
            
            if ($result) {
                $_SESSION['success_message'] = 'Pengajuan berhasil dihapus!';
            } else {
                $_SESSION['error_message'] = 'Gagal menghapus pengajuan!';
            }
            
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan');
            exit;
        }
    }
}
?>