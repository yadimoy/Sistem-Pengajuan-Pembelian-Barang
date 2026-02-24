<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-tasks"></i> Pengajuan Menunggu Persetujuan</h1>
        <p>Review dan berikan keputusan untuk pengajuan yang masuk</p>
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
            <h3>Daftar Pengajuan</h3>
        </div>
        
        <div class="card-body">
            <?php if (empty($pengajuan)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <p>Tidak ada pengajuan yang menunggu persetujuan</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Guru</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total Estimasi</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengajuan as $index => $p): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($p['nama_guru']); ?></strong><br>
                                        <small><?php echo $p['nip']; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                                    <td><?php echo $p['jumlah']; ?></td>
                                    <td><strong>Rp <?php echo number_format($p['estimasi_harga'] * $p['jumlah'], 0, ',', '.'); ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($p['tanggal_pengajuan'])); ?></td>
                                    <td>
                                        <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=kepsek/pengajuan_detail/<?php echo $p['id']; ?>" 
                                           class="btn btn-sm btn-primary" title="Detail & Keputusan">
                                            <i class="fas fa-eye"></i> Review
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>