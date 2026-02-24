<?php
require_once 'models/Pengajuan.php';

class KepsekController {
    private $pengajuanModel;
    
    public function __construct() {
        require_once 'includes/session.php';
        checkRole(['kepsek']);
        $this->pengajuanModel = new Pengajuan();
    }
    
    public function dashboard() {
        $pengajuanModel = $this->pengajuanModel;
        $stats = $pengajuanModel->getStatistics();
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/kepsek/dashboard.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function pengajuan() {
        $pengajuan = $this->pengajuanModel->getByStatus('menunggu');
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/kepsek/pengajuan_list.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function pengajuan_detail($id) {
        $pengajuan = $this->pengajuanModel->getById($id);
        
        if (!$pengajuan) {
            header('Location: ' . APP_URL . '/kepsek/pengajuan');
            exit;
        }
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/kepsek/pengajuan_detail.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function pengajuan_keputusan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['pengajuan_id'];
            $status = $_POST['status'];
            $catatan = isset($_POST['catatan']) ? $_POST['catatan'] : '';
            $alasan_penolakan = isset($_POST['alasan_penolakan']) ? $_POST['alasan_penolakan'] : '';
            
            $result = $this->pengajuanModel->updateStatus($id, $status, $catatan, $alasan_penolakan);
            
            if ($result) {
                $_SESSION['success_message'] = 'Keputusan berhasil disimpan!';
            } else {
                $_SESSION['error_message'] = 'Gagal menyimpan keputusan!';
            }
            
            header('Location: ' . APP_URL . '/kepsek/pengajuan');
            exit;
        }
    }
}
?>