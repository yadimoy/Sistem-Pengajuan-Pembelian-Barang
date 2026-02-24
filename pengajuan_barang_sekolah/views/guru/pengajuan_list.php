<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-list"></i> Daftar Pengajuan Saya</h1>
        <p>Lihat dan kelola semua pengajuan pembelian barang Anda</p>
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
            <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_tambah" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Ajukan Barang Baru
            </a>
        </div>
        
        <div class="card-body">
            <?php if (empty($pengajuan)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada pengajuan. Ajukan barang sekarang!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Estimasi Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengajuan as $index => $p): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                                    <td><?php echo $p['jumlah']; ?></td>
                                    <td>Rp <?php echo number_format($p['estimasi_harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'menunggu' => 'badge-warning',
                                            'disetujui' => 'badge-success',
                                            'ditolak' => 'badge-danger',
                                            'diproses' => 'badge-info',
                                            'selesai' => 'badge-success'
                                        ];
                                        $statusText = [
                                            'menunggu' => 'Menunggu',
                                            'disetujui' => 'Disetujui',
                                            'ditolak' => 'Ditolak',
                                            'diproses' => 'Diproses',
                                            'selesai' => 'Selesai'
                                        ];
                                        ?>
                                        <span class="badge <?php echo $statusClass[$p['status']]; ?>">
                                            <?php echo $statusText[$p['status']]; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($p['tanggal_pengajuan'])); ?></td>
                                    <td>
                                        <!-- ✅ Button Edit (hanya untuk status 'menunggu') -->
                                        <?php if ($p['status'] === 'menunggu'): ?>
                                            <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_edit/<?php echo $p['id']; ?>" 
                                               class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- ✅ Button Delete (hanya untuk status 'menunggu') -->
                                            <form action="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_delete" method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?')">
                                                <input type="hidden" name="pengajuan_id" value="<?php echo $p['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <!-- ✅ Button Detail (untuk semua status) -->
                                        <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_detail/<?php echo $p['id']; ?>" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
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

<style>
/* ... CSS sama seperti sebelumnya ... */
.btn-warning {
    background: #ffc107;
    color: #333;
    margin-right: 5px;
}

.btn-warning:hover {
    background: #e0a800;
}

.btn-danger {
    background: #dc3545;
    color: white;
    margin-right: 5px;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s;
}
</style>