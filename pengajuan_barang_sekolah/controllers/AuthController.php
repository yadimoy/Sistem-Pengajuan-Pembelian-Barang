<?php
require_once 'models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login() {
        require_once 'views/auth/login.php';
    }
    
    public function login_process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nip = $_POST['nip'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->login($nip, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nip'] = $user['nip'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['kelas_diampu'] = $user['kelas_diampu'] ?? '';
                $_SESSION['mata_pelajaran'] = $user['mata_pelajaran'] ?? '';
                
                // Redirect berdasarkan role
                switch ($user['role']) {
                    case 'guru':
                        header('Location: ' . APP_URL . '/index.php?url=guru/dashboard');
                        break;
                    case 'kepsek':
                        header('Location: ' . APP_URL . '/index.php?url=kepsek/dashboard');
                        break;
                    case 'tu':
                        header('Location: ' . APP_URL . '/index.php?url=tu/dashboard');
                        break;
                    default:
                        header('Location: ' . APP_URL . '/index.php?url=auth/login');
                }
                exit;
            } else {
                $_SESSION['error_message'] = 'NIP atau Password salah!';
                header('Location: ' . APP_URL . '/index.php?url=auth/login');
                exit;
            }
        }
    }
    
    // ✅ METHOD BARU: Halaman Registrasi
    public function register() {
        require_once 'views/auth/register.php';
    }
    
    // ✅ METHOD BARU: Proses Registrasi
    public function register_process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validasi input
            $nip = trim($_POST['nip']);
            $nama = trim($_POST['nama']);
            $kelas_diampu = trim($_POST['kelas_diampu']);
            $mata_pelajaran = trim($_POST['mata_pelajaran']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $password_confirm = $_POST['password_confirm'];
            
            // Validasi
            if (empty($nip) || empty($nama) || empty($kelas_diampu) || empty($mata_pelajaran) || empty($email) || empty($password)) {
                $_SESSION['error_message'] = 'Semua field wajib diisi!';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
            
            if ($password !== $password_confirm) {
                $_SESSION['error_message'] = 'Password dan konfirmasi password tidak sama!';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
            
            if (strlen($password) < 6) {
                $_SESSION['error_message'] = 'Password minimal 6 karakter!';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
            
            // Cek apakah NIP sudah terdaftar
            $existingUser = $this->userModel->getByNIP($nip);
            if ($existingUser) {
                $_SESSION['error_message'] = 'NIP sudah terdaftar! Silakan login atau gunakan NIP lain.';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
            
            // Cek apakah email sudah terdaftar
            $existingEmail = $this->userModel->getByEmail($email);
            if ($existingEmail) {
                $_SESSION['error_message'] = 'Email sudah terdaftar! Silakan gunakan email lain.';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
            
            // Data untuk insert
            $data = [
                'nip' => $nip,
                'nama' => $nama,
                'email' => $email,
                'password' => $password,
                'role' => 'guru',
                'kelas_diampu' => $kelas_diampu,
                'mata_pelajaran' => $mata_pelajaran
            ];
            
            $result = $this->userModel->create($data);
            
            if ($result) {
                $_SESSION['success_message'] = 'Registrasi berhasil! Silakan login dengan NIP dan password Anda.';
                header('Location: ' . APP_URL . '/index.php?url=auth/login');
                exit;
            } else {
                $_SESSION['error_message'] = 'Registrasi gagal! Silakan coba lagi.';
                header('Location: ' . APP_URL . '/index.php?url=auth/register');
                exit;
            }
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . APP_URL . '/index.php?url=auth/login');
        exit;
    }
}
?>