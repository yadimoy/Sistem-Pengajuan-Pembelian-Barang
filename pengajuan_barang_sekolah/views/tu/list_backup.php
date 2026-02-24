<?php
// ✅ HAPUS session_start() karena sudah ada di config.php
// ✅ GUNAKAN PATH ABSOLUT dari ROOT
require_once __DIR__ . '/../../lib/functions.php';

$backup_dir = __DIR__ . '/../../backup';
$backup_files = getListBackupFiles($backup_dir);
?>

<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-list"></i> Daftar File Backup</h1>
        <p>Lihat dan download file backup database Anda</p>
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
            <h2><i class="fas fa-file-archive"></i> File Backup Database</h2>
        </div>
        <div class="card-body">
            <?php if (empty($backup_files)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>Belum Ada File Backup</h3>
                    <p>Silakan lakukan backup terlebih dahulu untuk melihat daftar file backup.</p>
                    <a href="<?php echo APP_URL; ?>/index.php?url=tu/backup" class="btn btn-primary">
                        <i class="fas fa-download"></i> Lakukan Backup Sekarang
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th>Nama File</th>
                                <th style="width: 15%;">Ukuran</th>
                                <th style="width: 25%;">Tanggal Backup</th>
                                <th style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach ($backup_files as $file): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <i class="fas fa-file-code text-primary"></i>
                                    <strong><?php echo $file['name']; ?></strong>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?php echo formatSize($file['size']); ?></span>
                                </td>
                                <td>
                                    <i class="far fa-clock"></i> <?php echo $file['date']; ?>
                                </td>
                                <td>
                                    <a href="<?php echo $file['path']; ?>" class="btn btn-sm btn-success" download>
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="summary-info" style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
                    <p><strong>Total File Backup:</strong> <?php echo count($backup_files); ?> file</p>
                    <p><strong>Lokasi Penyimpanan:</strong> <?php echo realpath($backup_dir); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="action-buttons" style="margin-top: 20px;">
                <a href="<?php echo APP_URL; ?>/index.php?url=tu/backup" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Backup
                </a>
            </div>
        </div>
    </div>
</main>