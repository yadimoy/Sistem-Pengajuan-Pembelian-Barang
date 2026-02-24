<main class="main-content">
    <div class="header">
        <h1>Dashboard Kepala Sekolah</h1>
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
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Total Pengajuan</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['menunggu']; ?></h3>
                <p>Menunggu Persetujuan</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['disetujui']; ?></h3>
                <p>Disetujui</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-danger">
                <i class="fas fa-times"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['ditolak']; ?></h3>
                <p>Ditolak</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['diproses']; ?></h3>
                <p>Diproses TU</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['selesai']; ?></h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>
    
    <div class="quick-actions">
        <a href="<?php echo APP_URL; ?>/kepsek/pengajuan" class="btn btn-primary">
            <i class="fas fa-tasks"></i> Lihat Pengajuan Menunggu
        </a>
    </div>
</main>