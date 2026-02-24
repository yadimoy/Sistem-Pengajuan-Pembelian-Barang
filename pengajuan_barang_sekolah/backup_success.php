<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$page_title = "Backup Berhasil";
include 'admin/header.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-check-circle"></i> Backup Berhasil</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="admin/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="admin/backup.php">Backup Data</a></li>
                        <li class="breadcrumb-item active">Berhasil</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <!-- Card Sukses -->
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-check-circle"></i> Database telah berhasil dibackup
                            </h3>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-4">
                                <i class="fas fa-database fa-5x text-success"></i>
                            </div>
                            
                            <h2 class="text-success mb-4">
                                <strong>✓ Backup Berhasil!</strong>
                            </h2>
                            
                            <div class="alert alert-success">
                                <p class="mb-2"><strong>Nama File:</strong></p>
                                <p class="font-weight-bold text-break"><?php echo $_SESSION['backup_filename']; ?></p>
                            </div>
                            
                            <p class="text-muted">
                                File backup telah disimpan di folder <code>backup/</code>
                            </p>
                            
                            <div class="mt-4">
                                <a href="admin/list_backup.php" class="btn btn-primary btn-lg mr-2">
                                    <i class="fas fa-list"></i> Lihat Daftar Backup
                                </a>
                                <a href="admin/backup.php" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-redo"></i> Backup Lagi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php 
unset($_SESSION['backup_filename']);
include 'admin/footer.php'; 
?>