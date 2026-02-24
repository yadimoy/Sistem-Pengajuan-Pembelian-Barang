<main class="main-content">
    <div class="header">
        <h1>Dashboard Tata Usaha</h1>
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
            <div class="stat-icon bg-success">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['disetujui']; ?></h3>
                <p>Disetujui (Siap Diproses)</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $stats['diproses']; ?></h3>
                <p>Sedang Diproses</p>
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
        <a href="<?php echo APP_URL; ?>/tu/pengajuan" class="btn btn-primary">
            <i class="fas fa-shopping-cart"></i> Lihat Pengajuan Disetujui
        </a>
    </div>
</main>