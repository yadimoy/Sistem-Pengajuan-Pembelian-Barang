<?php require_once 'config/config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1><i class="fas fa-school"></i> <?php echo APP_NAME; ?></h1>
                <p>Sistem Pengajuan Pembelian Barang Sekolah</p>
            </div>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_SESSION['error_message']; ?>
                    <?php unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_SESSION['success_message']; ?>
                    <?php unset($_SESSION['success_message']); ?>
                </div>
            <?php endif; ?>
            
            <form action="<?php echo APP_URL; ?>/index.php?url=auth/login_process" method="POST" class="login-form">
                <div class="form-group">
                    <label for="nip"><i class="fas fa-id-card"></i> NIP</label>
                    <input type="text" id="nip" name="nip" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <!-- ✅ TAMBAHKAN LINK REGISTER -->
            <div class="login-footer" style="text-align: center; margin-top: 20px;">
                <p>Belum punya akun? <a href="<?php echo APP_URL; ?>/index.php?url=auth/register" style="color: #667eea; text-decoration: none;">Daftar di sini</a></p>
                <p style="margin-top: 10px; font-size: 12px; color: #666;">
                    <strong>Catatan:</strong> Untuk Kepala Sekolah dan TU, hubungi admin untuk pembuatan akun.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

<style>
/* ... CSS sama seperti sebelumnya ... */
.login-footer {
    text-align: center;
    margin-top: 20px;
    color: #666;
    font-size: 14px;
}

.login-footer a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.login-footer a:hover {
    text-decoration: underline;
}
</style>