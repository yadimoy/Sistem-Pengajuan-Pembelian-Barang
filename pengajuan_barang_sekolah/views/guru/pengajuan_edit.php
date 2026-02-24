<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-edit"></i> Edit Pengajuan Barang</h1>
        <p>Perbaiki data pengajuan yang sudah dibuat</p>
    </div>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $_SESSION['error_message']; ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h3>Form Edit Pengajuan</h3>
        </div>
        
        <div class="card-body">
            <form action="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="pengajuan_id" value="<?php echo $pengajuan['id']; ?>">
                
                <div class="form-group">
                    <label for="nama_barang">Nama Barang <span class="required">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang" required 
                           value="<?php echo htmlspecialchars($pengajuan['nama_barang']); ?>"
                           placeholder="Contoh: Laptop, Proyektor, dll">
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah <span class="required">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" required min="1" 
                           value="<?php echo $pengajuan['jumlah']; ?>"
                           placeholder="Jumlah barang yang dibutuhkan">
                </div>
                
                <div class="form-group">
                    <label for="estimasi_harga">Estimasi Harga (Rp) <span class="required">*</span></label>
                    <input type="text" id="estimasi_harga" name="estimasi_harga" required 
                           value="<?php echo $pengajuan['estimasi_harga']; ?>"
                           placeholder="Contoh: 1500000">
                    <small class="form-text">Masukkan angka tanpa titik/koma, contoh: 1500000</small>
                </div>
                
                <div class="form-group">
                    <label for="alasan_pembelian">Alasan Pembelian <span class="required">*</span></label>
                    <textarea id="alasan_pembelian" name="alasan_pembelian" required rows="5" 
                              placeholder="Jelaskan alasan dan kebutuhan pembelian barang ini"><?php echo htmlspecialchars($pengajuan['alasan_pembelian']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="file_bukti">File Bukti (Opsional)</label>
                    <?php if (!empty($pengajuan['file_bukti'])): ?>
                        <div style="margin-bottom: 10px;">
                            <i class="fas fa-paperclip"></i> File saat ini: 
                            <a href="http://localhost/pengajuan_barang_sekolah/uploads/bukti_pengajuan/<?php echo $pengajuan['file_bukti']; ?>" 
                               target="_blank"><?php echo $pengajuan['file_bukti']; ?></a>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="file_bukti" name="file_bukti" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text">Format: PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                    <small class="form-text">Kosongkan jika tidak ingin mengubah file</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validasi required fields
            const nama = document.getElementById('nama_barang').value.trim();
            const jumlah = document.getElementById('jumlah').value.trim();
            const harga = document.getElementById('estimasi_harga').value.trim();
            const alasan = document.getElementById('alasan_pembelian').value.trim();
            
            if (!nama || !jumlah || !harga || !alasan) {
                e.preventDefault();
                alert('Semua field wajib diisi!');
                return false;
            }
            
            // Validasi harga minimal 1000
            const hargaNumeric = parseInt(harga.replace(/[^\d]/g, ''));
            if (isNaN(hargaNumeric) || hargaNumeric < 1000) {
                e.preventDefault();
                alert('Estimasi harga minimal Rp 1.000!');
                return false;
            }
            
            // Remove formatting before submit
            document.getElementById('estimasi_harga').value = hargaNumeric;
            
            // Tampilkan loading
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btn.disabled = true;
            
            return true;
        });
    }
});
</script>