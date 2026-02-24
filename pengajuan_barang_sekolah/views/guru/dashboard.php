<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-home"></i> Dashboard Guru</h1>
        <p>Selamat datang, <?php echo $_SESSION['nama']; ?>!</p>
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
    
    <!-- ✅ INFO PROFIL GURU -->
    <div class="card mb-4">
        <div class="card-header">
            <h3><i class="fas fa-user"></i> Profil Saya</h3>
        </div>
        <div class="card-body">
            <div class="profile-info">
                <div class="profile-item">
                    <label><i class="fas fa-user"></i> Nama Lengkap:</label>
                    <span><strong><?php echo $_SESSION['nama']; ?></strong></span>
                </div>
                <div class="profile-item">
                    <label><i class="fas fa-id-card"></i> NIP:</label>
                    <span><?php echo $_SESSION['nip']; ?></span>
                </div>
                <div class="profile-item">
                    <label><i class="fas fa-chalkboard"></i> Kelas yang Diampu:</label>
                    <span><strong><?php echo $_SESSION['kelas_diampu']; ?></strong></span>
                </div>
                <div class="profile-item">
                    <label><i class="fas fa-book"></i> Mata Pelajaran:</label>
                    <span><?php echo $_SESSION['mata_pelajaran']; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Pengajuan -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $totalPengajuan; ?></h3>
                <p>Total Pengajuan</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $pending; ?></h3>
                <p>Menunggu Persetujuan</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $disetujui; ?></h3>
                <p>Disetujui</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-danger">
                <i class="fas fa-times"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $ditolak; ?></h3>
                <p>Ditolak</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $diproses; ?></h3>
                <p>Diproses</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $selesai; ?></h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>
    
    <div class="quick-actions">
        <a href="<?php echo APP_URL; ?>/index.php?url=guru/pengajuan_tambah" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajukan Barang Baru
        </a>
        <a href="<?php echo APP_URL; ?>/index.php?url=guru/pengajuan" class="btn btn-secondary">
            <i class="fas fa-list"></i> Lihat Semua Pengajuan
        </a>
    </div>
</main>

<style>
.profile-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.profile-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.profile-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.profile-item span {
    color: #2c3e50;
    font-size: 16px;
}

.profile-item i {
    margin-right: 8px;
    color: #667eea;
}

.mb-4 {
    margin-bottom: 24px;
}
</style>