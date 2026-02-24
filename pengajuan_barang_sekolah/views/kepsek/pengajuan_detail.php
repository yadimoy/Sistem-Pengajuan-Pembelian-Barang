<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-eye"></i> Detail Pengajuan & Keputusan</h1>
        <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=kepsek/pengajuan" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Informasi Pengajuan</h3>
                </div>
                
                <div class="card-body">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Nama Guru:</label>
                            <span><strong><?php echo htmlspecialchars($pengajuan['nama_guru']); ?></strong></span>
                        </div>
                        
                        <div class="detail-item">
                            <label>NIP:</label>
                            <span><?php echo $pengajuan['nip']; ?></span>
                        </div>
                        
                        <div class="detail-item">
                            <label>Nama Barang:</label>
                            <span><?php echo htmlspecialchars($pengajuan['nama_barang']); ?></span>
                        </div>
                        
                        <div class="detail-item">
                            <label>Jumlah:</label>
                            <span><?php echo $pengajuan['jumlah']; ?> unit</span>
                        </div>
                        
                        <div class="detail-item">
                            <label>Estimasi Harga/Unit:</label>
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
                        
                        <div class="detail-item full-width">
                            <label>Alasan Pembelian:</label>
                            <span><?php echo nl2br(htmlspecialchars($pengajuan['alasan_pembelian'])); ?></span>
                        </div>
                        
                        <?php if ($pengajuan['file_bukti']): ?>
                            <div class="detail-item full-width">
                                <label>File Bukti:</label>
                                <a href="http://localhost/pengajuan_barang_sekolah/uploads/bukti_pengajuan/<?php echo $pengajuan['file_bukti']; ?>" 
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-download"></i> Download File
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Keputusan</h3>
                </div>
                
                <div class="card-body">
                    <!-- ✅ FORM YANG SUDAH DIPERBAIKI - TANPA JAVASCRIPT YANG MENGHALANGI -->
                    <form action="http://localhost/pengajuan_barang_sekolah/index.php?url=kepsek/pengajuan_keputusan" method="POST">
                        <input type="hidden" name="pengajuan_id" value="<?php echo $pengajuan['id']; ?>">
                        
                        <div class="form-group">
                            <label>Status Pengajuan:</label>
                            <div class="radio-group" style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="radio" name="status" value="disetujui" required checked>
                                    <i class="fas fa-check-circle text-success"></i> Setujui
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="radio" name="status" value="ditolak" required>
                                    <i class="fas fa-times-circle text-danger"></i> Tolak
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group" id="catatanGroup">
                            <label for="catatan">Catatan (Opsional):</label>
                            <textarea id="catatan" name="catatan" rows="3" 
                                      placeholder="Tambahkan catatan atau saran..."></textarea>
                        </div>
                        
                        <div class="form-group" id="alasanGroup" style="display: none;">
                            <label for="alasan_penolakan" class="text-danger">Alasan Penolakan <span class="required">*</span>:</label>
                            <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" 
                                      placeholder="Jelaskan alasan penolakan..."></textarea>
                        </div>
                        
                        <div class="form-actions" style="margin-top: 20px;">
                            <button type="submit" name="action" value="setujui" class="btn btn-success btn-block">
                                <i class="fas fa-check"></i> Setujui Pengajuan
                            </button>
                            <button type="submit" name="action" value="tolak" class="btn btn-danger btn-block" style="display: none;" id="btnTolak">
                                <i class="fas fa-times"></i> Tolak Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- ✅ JAVASCRIPT YANG SUDAH DIPERBAIKI -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusRadios = document.querySelectorAll('input[name="status"]');
    const catatanGroup = document.getElementById('catatanGroup');
    const alasanGroup = document.getElementById('alasanGroup');
    const btnSetuju = document.querySelector('button[value="setujui"]');
    const btnTolak = document.getElementById('btnTolak');
    const alasanPenolakan = document.getElementById('alasan_penolakan');
    
    // Toggle form fields based on status selection
    statusRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'disetujui') {
                catatanGroup.style.display = 'block';
                alasanGroup.style.display = 'none';
                btnSetuju.style.display = 'block';
                btnTolak.style.display = 'none';
                alasanPenolakan.removeAttribute('required');
            } else {
                catatanGroup.style.display = 'none';
                alasanGroup.style.display = 'block';
                btnSetuju.style.display = 'none';
                btnTolak.style.display = 'block';
                alasanPenolakan.setAttribute('required', 'required');
            }
        });
    });
    
    // Simple validation before submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const status = document.querySelector('input[name="status"]:checked').value;
            
            if (status === 'ditolak') {
                const alasan = alasanPenolakan.value.trim();
                if (!alasan) {
                    e.preventDefault();
                    alert('Alasan penolakan wajib diisi!');
                    alasanPenolakan.focus();
                    return false;
                }
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]:not([style*="display: none"])');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                submitBtn.disabled = true;
            }
            
            return true;
        });
    }
});
</script>