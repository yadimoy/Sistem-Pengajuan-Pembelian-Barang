<?php
require_once 'Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function login($nip, $password) {
        $sql = "SELECT * FROM users WHERE nip = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $nip);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }
    
    // ✅ METHOD BARU: Cek NIP
    public function getByNIP($nip) {
        $sql = "SELECT * FROM users WHERE nip = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $nip);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // ✅ METHOD BARU: Cek Email
    public function getByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // ✅ UPDATE METHOD CREATE untuk support field baru
    public function create($data) {
        $sql = "INSERT INTO users (nip, nama, email, password, role, kelas_diampu, mata_pelajaran) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssss", 
            $data['nip'], 
            $data['nama'], 
            $data['email'], 
            password_hash($data['password'], PASSWORD_DEFAULT), 
            $data['role'],
            $data['kelas_diampu'],
            $data['mata_pelajaran']
        );
        return $stmt->execute();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM users ORDER BY role, nama";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE users SET nama = ?, email = ?, role = ?, kelas_diampu = ?, mata_pelajaran = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssi", 
            $data['nama'], 
            $data['email'], 
            $data['role'],
            $data['kelas_diampu'],
            $data['mata_pelajaran'],
            $id
        );
        return $stmt->execute();
    }
    
    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>