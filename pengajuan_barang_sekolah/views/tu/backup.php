<?php
// ✅ HAPUS session_start() karena sudah ada di config.php
// ✅ GUNAKAN PATH ABSOLUT dari ROOT
require_once __DIR__ . '/../../lib/functions.php';
require_once __DIR__ . '/../../config/database.php';

$backup_dir = __DIR__ . '/../../backup';
$backup_files = getListBackupFiles($backup_dir);
?>

<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-database"></i> Backup Data</h1>
        <p>Lakukan backup database sistem pengajuan barang sekolah</p>
    </div>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $_SESSION['success_message']; ?>
            <?php unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $_SESSION['error_message']; ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-download"></i> Form Backup Database</h2>
        </div>
        <div class="card-body">
            <div class="info-box">
                <div class="info-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="info-content">
                    <h4>Informasi Backup</h4>
                    <p>Fitur ini akan membuat backup seluruh database sistem pengajuan barang sekolah. File backup akan disimpan dalam format SQL dengan nama file yang mengandung timestamp otomatis.</p>
                </div>
            </div>
            
            <form action="<?php echo APP_URL; ?>/index.php?url=tu/process_backup" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin melakukan backup database?');">
                <div class="form-group">
                    <label for="dbname"><strong>Nama Database:</strong></label>
                    <input type="text" class="form-control" id="dbname" value="<?php echo DB_NAME; ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="backup_dir"><strong>Direktori Backup:</strong></label>
                    <input type="text" class="form-control" id="backup_dir" value="<?php echo realpath($backup_dir); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label><strong>Jumlah File Backup Saat Ini:</strong></label>
                    <input type="text" class="form-control" value="<?php echo count($backup_files); ?> file" readonly>
                </div>
                
                <button type="submit" name="do_backup" class="btn btn-success btn-lg">
                    <i class="fas fa-download"></i> Lakukan Backup Sekarang
                </button>
                
                <a href="<?php echo APP_URL; ?>/index.php?url=tu/list_backup" class="btn btn-info">
                    <i class="fas fa-list"></i> Lihat Daftar Backup
                </a>
            </form>
        </div>
    </div>
</main>