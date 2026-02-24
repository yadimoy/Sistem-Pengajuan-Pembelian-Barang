<?php
require_once 'models/Pengajuan.php';

class TUController {
    private $pengajuanModel;
    
    public function __construct() {
        require_once 'includes/session.php';
        checkRole(['tu']);
        $this->pengajuanModel = new Pengajuan();
    }
    
    public function dashboard() {
        $pengajuanModel = $this->pengajuanModel;
        $stats = $pengajuanModel->getStatistics();
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/tu/dashboard.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function pengajuan() {
        $pengajuan = $this->pengajuanModel->getByStatus('disetujui');
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/tu/pengajuan_list.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD BARU: Proses Pengajuan
    public function proses_pengajuan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['pengajuan_id'];
            $action = $_POST['action'];
            
            $result = false;
            $message = '';
            
            if ($action === 'diproses') {
                $result = $this->pengajuanModel->setDiproses($id);
                $message = 'Pengajuan berhasil diproses!';
            } else if ($action === 'selesai') {
                $result = $this->pengajuanModel->setSelesai($id);
                $message = 'Pengajuan berhasil diselesaikan!';
            }
            
            if ($result) {
                $_SESSION['success_message'] = $message;
            } else {
                $_SESSION['error_message'] = 'Gagal memproses pengajuan!';
            }
            
            header('Location: http://localhost/pengajuan_barang_sekolah/index.php?url=tu/pengajuan');
            exit;
        }
    }
    
    // ✅ METHOD BARU: Menu Backup Data
    public function backup() {
        require_once __DIR__ . '/../lib/functions.php';
        require_once __DIR__ . '/../config/database.php';
        
        $backup_dir = __DIR__ . '/../backup';
        $backup_files = getListBackupFiles($backup_dir);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/tu/backup.php';
        require_once 'views/layouts/footer.php';
    }
    
    // ✅ METHOD BARU: Proses Backup
    public function process_backup() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['do_backup'])) {
            header("Location: http://localhost/pengajuan_barang_sekolah/index.php?url=tu/backup");
            exit();
        }
        
        require_once __DIR__ . '/../lib/functions.php';
        require_once __DIR__ . '/../config/database.php';
        
        $backup_dir = __DIR__ . '/../backup';
        $result = backupDatabase(DB_HOST, DB_USER, DB_PASS, DB_NAME, $backup_dir);
        
        if ($result['status'] == 'success') {
            $_SESSION['success_message'] = 'Database telah berhasil dibackup - File: ' . $result['filename'];
        } else {
            $_SESSION['error_message'] = $result['message'];
        }
        
        header("Location: http://localhost/pengajuan_barang_sekolah/index.php?url=tu/list_backup");
        exit();
    }
    
    // ✅ METHOD BARU: Daftar Backup
    public function list_backup() {
        require_once __DIR__ . '/../lib/functions.php';
        
        $backup_dir = __DIR__ . '/../backup';
        $backup_files = getListBackupFiles($backup_dir);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/tu/list_backup.php';
        require_once 'views/layouts/footer.php';
    }
}
?>