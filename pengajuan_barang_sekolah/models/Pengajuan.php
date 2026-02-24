<?php
require_once 'Database.php';

class Pengajuan {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Get all pengajuan dengan join user
    public function getAll() {
        $sql = "SELECT p.*, u.nama as nama_guru, u.nip, u.role 
                FROM pengajuan p 
                JOIN users u ON p.user_id = u.id 
                ORDER BY p.tanggal_pengajuan DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get pengajuan by user
    public function getByUser($userId) {
        $sql = "SELECT * FROM pengajuan WHERE user_id = ? ORDER BY tanggal_pengajuan DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get pengajuan by status
    public function getByStatus($status) {
        $sql = "SELECT p.*, u.nama as nama_guru, u.nip 
                FROM pengajuan p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.status = ? 
                ORDER BY p.tanggal_pengajuan DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get pengajuan by ID
    public function getById($id) {
        $sql = "SELECT p.*, u.nama as nama_guru, u.nip, u.role 
                FROM pengajuan p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // ✅ CREATE NEW PENGAJUAN
    public function create($data) {
        $sql = "INSERT INTO pengajuan (user_id, nama_barang, jumlah, estimasi_harga, alasan_pembelian, file_bukti, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'menunggu')";
        $stmt = $this->db->prepare($sql);
        
        $file_bukti = $data['file_bukti'] ?? null;
        
        $stmt->bind_param("isidss", 
            $data['user_id'], 
            $data['nama_barang'], 
            $data['jumlah'], 
            $data['estimasi_harga'], 
            $data['alasan_pembelian'],
            $file_bukti
        );
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // ✅ UPDATE PENGAJUAN
    public function update($id, $data) {
        $sql = "UPDATE pengajuan SET 
                nama_barang = ?, 
                jumlah = ?, 
                estimasi_harga = ?, 
                alasan_pembelian = ?, 
                file_bukti = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sidssi", 
            $data['nama_barang'],
            $data['jumlah'],
            $data['estimasi_harga'],
            $data['alasan_pembelian'],
            $data['file_bukti'],
            $id
        );
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // ✅ DELETE PENGAJUAN - METHOD BARU!
    public function delete($id) {
        $sql = "DELETE FROM pengajuan WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // Update status pengajuan (Kepsek Approval)
    public function updateStatus($id, $status, $catatan = '', $alasan_penolakan = '') {
        $stmt = null;
        
        if ($status === 'ditolak') {
            $sql = "UPDATE pengajuan SET status = ?, alasan_penolakan = ?, tanggal_ditolak = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ssi", $status, $alasan_penolakan, $id);
        } else if ($status === 'disetujui') {
            $sql = "UPDATE pengajuan SET status = ?, catatan_kepsek = ?, tanggal_disetujui = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ssi", $status, $catatan, $id);
        } else {
            $sql = "UPDATE pengajuan SET status = ?, catatan_kepsek = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ssi", $status, $catatan, $id);
        }
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // Update status to Diproses (TU)
    public function setDiproses($id) {
        $sql = "UPDATE pengajuan SET status = 'diproses', tanggal_diproses = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // Update status to Selesai (TU)
    public function setSelesai($id) {
        $sql = "UPDATE pengajuan SET status = 'selesai', tanggal_selesai = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    
    // Count pengajuan by user
    public function countByUser($userId) {
        $sql = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }
    
    // Count pengajuan by status
    public function countByStatus($status) {
        $sql = "SELECT COUNT(*) as total FROM pengajuan WHERE status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }
    
    // Count pengajuan by user and status
    public function countByUserStatus($userId, $status) {
        $sql = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = ? AND status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("is", $userId, $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }
    
    // Get statistics
    public function getStatistics() {
        $stats = [];
        
        // Total pengajuan
        $result = $this->db->query("SELECT COUNT(*) as total FROM pengajuan");
        $stats['total'] = $result->fetch_assoc()['total'];
        
        // Status counts
        $statuses = ['menunggu', 'disetujui', 'ditolak', 'diproses', 'selesai'];
        foreach ($statuses as $status) {
            $result = $this->db->query("SELECT COUNT(*) as total FROM pengajuan WHERE status = '$status'");
            $stats[$status] = $result->fetch_assoc()['total'];
        }
        
        return $stats;
    }
}
?>