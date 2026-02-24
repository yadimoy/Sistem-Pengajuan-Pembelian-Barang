<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-eye"></i> Detail Pengajuan</h1>
        <a href="<?php echo APP_URL; ?>/guru/pengajuan" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3>Informasi Pengajuan</h3>
        </div>
        
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Nama Barang:</label>
                    <span><?php echo htmlspecialchars($pengajuan['nama_barang']); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Jumlah:</label>
                    <span><?php echo $pengajuan['jumlah']; ?> unit</span>
                </div>
                
                <div class="detail-item">
                    <label>Estimasi Harga:</label>
                    <span>Rp <?php echo number_format($pengajuan['estimasi_harga'], 0, ',', '.'); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Total Estimasi:</label>
                    <span><strong>Rp <?php echo number_format($pengajuan['estimasi_harga'] * $pengajuan['jumlah'], 0, ',', '.'); ?></strong></span>
                </div>
                
                <div class="detail-item">
                    <label>Tanggal Pengajuan:</label>
                    <span><?php echo date('d/m/Y H:i', strtotime($pengajuan['tanggal_pengajuan'])); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Status:</label>
                    <?php
                    $statusClass = [
                        'menunggu' => 'badge-warning',
                        'disetujui' => 'badge-success',
                        'ditolak' => 'badge-danger',
                        'diproses' => 'badge-info',
                        'selesai' => 'badge-success'
                    ];
                    $statusText = [
                        'menunggu' => 'Menunggu Persetujuan',
                        'disetujui' => 'Disetujui Kepala Sekolah',
                        'ditolak' => 'Ditolak Kepala Sekolah',
                        'diproses' => 'Sedang Diproses TU',
                        'selesai' => 'Pembelian Selesai'
                    ];
                    ?>
                    <span class="badge <?php echo $statusClass[$pengajuan['status']]; ?>">
                        <?php echo $statusText[$pengajuan['status']]; ?>
                    </span>
                </div>
                
                <?php if ($pengajuan['status'] === 'ditolak' && $pengajuan['alasan_penolakan']): ?>
                    <div class="detail-item full-width">
                        <label>Alasan Penolakan:</label>
                        <span class="text-danger"><?php echo nl2br(htmlspecialchars($pengajuan['alasan_penolakan'])); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($pengajuan['status'] === 'disetujui' && $pengajuan['catatan_kepsek']): ?>
                    <div class="detail-item full-width">
                        <label>Catatan Kepala Sekolah:</label>
                        <span><?php echo nl2br(htmlspecialchars($pengajuan['catatan_kepsek'])); ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="detail-item full-width">
                    <label>Alasan Pembelian:</label>
                    <span><?php echo nl2br(htmlspecialchars($pengajuan['alasan_pembelian'])); ?></span>
                </div>
                
                <?php if ($pengajuan['file_bukti']): ?>
                    <div class="detail-item full-width">
                        <label>File Bukti:</label>
                        <a href="<?php echo APP_URL; ?>/uploads/bukti_pengajuan/<?php echo $pengajuan['file_bukti']; ?>" 
                           target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>