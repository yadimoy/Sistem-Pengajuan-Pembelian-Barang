<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-shopping-cart"></i> Pengajuan Disetujui - Siap Diproses</h1>
        <p>Kelola pengajuan yang sudah disetujui oleh Kepala Sekolah</p>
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
            <h3>Daftar Pengajuan Disetujui</h3>
        </div>
        
        <div class="card-body">
            <?php if (empty($pengajuan)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <p>Tidak ada pengajuan yang perlu diproses</p>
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
                                <th>Tanggal Disetujui</th>
                                <th>Status</th>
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
                                    <td><?php echo date('d/m/Y H:i', strtotime($p['tanggal_disetujui'])); ?></td>
                                    <td>
                                        <span class="badge badge-success">Disetujui</span>
                                    </td>
                                    <td>
                                        <!-- ✅ PERBAIKAN: Gunakan form dengan URL yang benar -->
                                        <form action="http://localhost/pengajuan_barang_sekolah/index.php?url=tu/proses_pengajuan" method="POST" style="display: inline;">
                                            <input type="hidden" name="pengajuan_id" value="<?php echo $p['id']; ?>">
                                            <input type="hidden" name="action" value="diproses">
                                            <button type="submit" class="btn btn-sm btn-info" title="Mulai Proses Pembelian"
                                                    onclick="return confirm('Apakah Anda yakin akan memulai proses pembelian?')">
                                                <i class="fas fa-shopping-cart"></i> Proses
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header">
            <h3>Pengajuan Sedang Diproses</h3>
        </div>
        
        <div class="card-body">
            <?php 
            $pengajuanDiproses = $this->pengajuanModel->getByStatus('diproses');
            ?>
            
            <?php if (empty($pengajuanDiproses)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Tidak ada pengajuan yang sedang diproses</p>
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
                                <th>Tanggal Diproses</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengajuanDiproses as $index => $p): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($p['nama_guru']); ?></strong><br>
                                        <small><?php echo $p['nip']; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                                    <td><?php echo $p['jumlah']; ?></td>
                                    <td><strong>Rp <?php echo number_format($p['estimasi_harga'] * $p['jumlah'], 0, ',', '.'); ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($p['tanggal_diproses'])); ?></td>
                                    <td>
                                        <form action="http://localhost/pengajuan_barang_sekolah/index.php?url=tu/proses_pengajuan" method="POST" style="display: inline;">
                                            <input type="hidden" name="pengajuan_id" value="<?php echo $p['id']; ?>">
                                            <input type="hidden" name="action" value="selesai">
                                            <button type="submit" class="btn btn-sm btn-success" title="Tandai Sebagai Selesai"
                                                    onclick="return confirm('Apakah barang sudah berhasil dibeli?')">
                                                <i class="fas fa-check"></i> Selesai
                                            </button>
                                        </form>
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
.mt-4 {
    margin-top: 24px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #7f8c8d;
}

.empty-state i {
    font-size: 60px;
    margin-bottom: 20px;
    opacity: 0.3;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background: #f8f9fa;
}

.table th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #2c3e50;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    padding: 15px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}

.table tbody tr:hover {
    background: #f8f9fa;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
}
</style>