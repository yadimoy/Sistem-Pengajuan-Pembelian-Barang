<aside class="sidebar">
    <div class="logo">
        <h2><i class="fas fa-school"></i> <?php echo APP_NAME; ?></h2>
    </div>
    
    <div class="user-info">
        <div class="user-avatar">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="user-details">
            <h4><?php echo $_SESSION['nama']; ?></h4>
            <?php if ($_SESSION['role'] === 'guru'): ?>
                <p class="user-role"><i class="fas fa-chalkboard-teacher"></i> Guru</p>
                <?php if (!empty($_SESSION['kelas_diampu'])): ?>
                    <p class="user-class"><i class="fas fa-chalkboard"></i> Kelas: <?php echo $_SESSION['kelas_diampu']; ?></p>
                <?php endif; ?>
                <?php if (!empty($_SESSION['mata_pelajaran'])): ?>
                    <p class="user-subject"><i class="fas fa-book"></i> <?php echo $_SESSION['mata_pelajaran']; ?></p>
                <?php endif; ?>
            <?php else: ?>
                <p class="user-role"><i class="fas fa-user-tag"></i> <?php echo ucfirst($_SESSION['role']); ?></p>
            <?php endif; ?>
            <p class="user-nip"><i class="fas fa-id-card"></i> <?php echo $_SESSION['nip']; ?></p>
        </div>
    </div>
    
    <nav class="menu">
        <?php if ($_SESSION['role'] === 'guru'): ?>
            <a href="<?php echo APP_URL; ?>/index.php?url=guru/dashboard" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'guru/dashboard') !== false ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="<?php echo APP_URL; ?>/index.php?url=guru/pengajuan" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'guru/pengajuan') !== false && strpos($_SERVER['REQUEST_URI'], 'pengajuan_tambah') === false && strpos($_SERVER['REQUEST_URI'], 'pengajuan_detail') === false ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> Daftar Pengajuan
            </a>
            <a href="<?php echo APP_URL; ?>/index.php?url=guru/pengajuan_tambah" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'pengajuan_tambah') !== false ? 'active' : ''; ?>">
                <i class="fas fa-plus"></i> Ajukan Barang
            </a>
        <?php elseif ($_SESSION['role'] === 'kepsek'): ?>
            <a href="<?php echo APP_URL; ?>/index.php?url=kepsek/dashboard" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'kepsek/dashboard') !== false ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="<?php echo APP_URL; ?>/index.php?url=kepsek/pengajuan" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'kepsek/pengajuan') !== false ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> Pengajuan Menunggu
            </a>
        <?php elseif ($_SESSION['role'] === 'tu'): ?>
            <a href="<?php echo APP_URL; ?>/index.php?url=tu/dashboard" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'tu/dashboard') !== false ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="<?php echo APP_URL; ?>/index.php?url=tu/pengajuan" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'tu/pengajuan') !== false ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> Pengajuan Disetujui
            </a>
            <!-- ✅ MENU BARU: Backup Data -->
            <a href="<?php echo APP_URL; ?>/index.php?url=tu/backup" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'backup') !== false ? 'active' : ''; ?>">
                <i class="fas fa-database"></i> Backup Data
            </a>
        <?php endif; ?>
        
        <a href="<?php echo APP_URL; ?>/index.php?url=auth/logout" class="logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>

<style>
.user-info {
    padding: 20px;
    background: #34495e;
    text-align: center;
    border-bottom: 1px solid #2c3e50;
}
.user-avatar {
    font-size: 48px;
    color: #3498db;
    margin-bottom: 10px;
}
.user-details h4 {
    color: white;
    margin: 5px 0;
    font-size: 18px;
}
.user-role {
    color: #3498db;
    font-weight: 500;
    margin: 3px 0;
    font-size: 14px;
}
.user-class {
    color: #1abc9c;
    font-size: 13px;
    margin: 2px 0;
}
.user-subject {
    color: #f1c40f;
    font-size: 13px;
    margin: 2px 0;
}
.user-nip {
    color: #bdc3c7;
    font-size: 12px;
    margin-top: 8px;
    font-style: italic;
}

/* ✅ Styling untuk menu Backup Data */
nav.menu a {
    display: block;
    padding: 15px 20px;
    color: #ecf0f1;
    text-decoration: none;
    transition: all 0.3s;
    border-left: 4px solid transparent;
}
nav.menu a:hover {
    background: #2c3e50;
    border-left-color: #3498db;
}
nav.menu a.active {
    background: #3498db;
    border-left-color: #2980b9;
    color: white;
    font-weight: 600;
}
nav.menu a.logout {
    margin-top: 20px;
    background: #e74c3c;
}
nav.menu a.logout:hover {
    background: #c0392b;
    border-left-color: #c0392b;
}
</style>