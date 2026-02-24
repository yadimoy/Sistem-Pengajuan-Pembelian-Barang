<main class="main-content">
    <div class="header">
        <h1><i class="fas fa-plus"></i> Ajukan Pembelian Barang</h1>
        <p>Lengkapi form berikut untuk mengajuan pembelian barang</p>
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
            <h3>Form Pengajuan</h3>
        </div>
        
        <div class="card-body">
            <form id="formPengajuan" action="http://localhost/pengajuan_barang_sekolah/index.php?url=guru/pengajuan_simpan" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_barang">Nama Barang <span class="required">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang" required 
                           placeholder="Contoh: Laptop, Proyektor, dll">
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah <span class="required">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" required min="1" 
                           placeholder="Jumlah barang yang dibutuhkan">
                </div>
                
                <div class="form-group">
                    <label for="estimasi_harga">Estimasi Harga (Rp) <span class="required">*</span></label>
                    <input type="text" id="estimasi_harga" name="estimasi_harga" required 
                           placeholder="Contoh: 1.500.000" data-type="currency">
                    <small class="form-text">Format: 1.500.000 atau 1500000</small>
                </div>
                
                <div class="form-group">
                    <label for="alasan_pembelian">Alasan Pembelian <span class="required">*</span></label>
                    <textarea id="alasan_pembelian" name="alasan_pembelian" required rows="5" 
                              placeholder="Jelaskan alasan dan kebutuhan pembelian barang ini"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="file_bukti">File Bukti (Opsional)</label>
                    <input type="file" id="file_bukti" name="file_bukti" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text">Format: PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengajuan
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
    const form = document.getElementById('formPengajuan');
    
    // Format Rupiah
    const currencyInput = document.getElementById('estimasi_harga');
    if (currencyInput) {
        currencyInput.addEventListener('input', function(e) {
            // Remove all non-digit characters
            let value = this.value.replace(/[^\d]/g, '');
            
            // Format with thousand separator
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                this.value = value;
            }
        });
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted!');
            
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
            
            // Remove formatting from harga before submit
            const hargaClean = document.getElementById('estimasi_harga').value.replace(/[^\d]/g, '');
            if (parseInt(hargaClean) < 1000) {
                e.preventDefault();
                alert('Estimasi harga minimal Rp 1.000!');
                return false;
            }
            
            // Set clean value to hidden input or replace the value
            document.getElementById('estimasi_harga').value = hargaClean;
            
            // Tampilkan loading
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btn.disabled = true;
            
            console.log('Form validation passed, submitting...');
            return true;
        });
    }
});
</script>