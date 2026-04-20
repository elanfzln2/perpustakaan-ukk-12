<style>
    /* Styling Cover Upload untuk Halaman Tambah */
    .edit-cover-wrapper { text-align: center; margin-bottom: 30px; padding-top: 10px; }
    .book-cover-display {
        width: 160px; height: 230px; background: #f8f9fa; border-radius: 12px;
        display: inline-block; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        margin-bottom: 15px; border: 3px dashed #cbd5e1; transition: 0.3s;
    }
    .book-cover-display img { width: 100%; height: 100%; object-fit: cover; }
    .btn-ganti-cover {
        background-color: white; color: #00b964; border: 1px solid #00b964;
        padding: 6px 15px; border-radius: 8px; font-weight: 600; font-size: 13px;
        cursor: pointer; transition: 0.3s; display: inline-block;
    }
    .btn-ganti-cover:hover { background-color: #00b964; color: white; }
    
    /* Styling Form Input */
    .form-card { background: #fff; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eaeaea; }
    .form-label { font-size: 14px; color: #475569; margin-bottom: 8px; }
    .form-control { border-radius: 8px; border: 1px solid #e2e8f0; padding: 10px 15px; font-size: 14px; transition: 0.3s; }
    .form-control:focus { border-color: #00b964; box-shadow: 0 0 0 0.2rem rgba(0, 185, 100, 0.15); }
    .section-title { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #f1f5f9; }
</style>

<div class="dashboard-container">

    <div class="page-header mb-4">
        <h2><i class="bi bi-journal-plus me-2 text-success"></i>Tambah Data Buku</h2>
        <p class="text-muted">Menambahkan koleksi buku baru ke katalog perpustakaan</p>
    </div>

    <div class="form-card">
        <form action="<?= base_url('buku/tambah') ?>" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-lg-4 border-end">
                    <div class="edit-cover-wrapper">
                        <div class="book-cover-display" id="coverContainer">
                            <img id="previewImage" src="<?= base_url('uploads/buku/') ?>" alt="Cover Placeholder">
                        </div>
                        
                        <div class="d-flex flex-column align-items-center">
                            <span class="badge rounded-pill mb-2" style="background-color: #e8f8f1; color: #00b964; border: 1px solid #00b964; padding: 5px 12px;">
                                <i class="bi bi-star-fill me-1"></i> Koleksi Baru
                            </span>
                            <h5 class="fw-bold text-dark mb-1">Cover Buku</h5>
                            <p class="text-muted small mb-3">Format: JPG, PNG, JPEG</p>
                            
                            <label class="btn-ganti-cover">
                                <i class="bi bi-upload me-1"></i> Pilih Foto
                                <input type="file" name="gambar" id="uploadInput" style="display: none;" accept="image/*">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 ps-lg-4">
                    <div class="section-title">
                        <i class="bi bi-info-circle text-primary me-2"></i>Informasi Utama Buku
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kode Buku <span class="text-danger">*</span></label>
                            <input type="text" name="kode_buku" class="form-control bg-light" value="<?= set_value('kode_buku') ?>" placeholder="Contoh: BK-001" required>
                            <?= form_error('kode_buku', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="kategori" class="form-control" value="<?= set_value('kategori') ?>" placeholder="Contoh: Pemrograman" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" value="<?= set_value('judul') ?>" placeholder="Masukkan judul lengkap buku" required>
                            <?= form_error('judul', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Pengarang <span class="text-danger">*</span></label>
                            <input type="text" name="pengarang" class="form-control" value="<?= set_value('pengarang') ?>" placeholder="Nama penulis buku" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" name="penerbit" class="form-control" value="<?= set_value('penerbit') ?>" placeholder="Nama penerbit buku" required>
                        </div>
                    </div>

                    <div class="section-title mt-2">
                        <i class="bi bi-sliders text-warning me-2"></i>Detail Spesifik
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_terbit" class="form-control" value="<?= set_value('tahun_terbit') ?>" placeholder="Contoh: 2023" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stok Tersedia <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" value="<?= set_value('stok') ?>" placeholder="Jumlah stok" required min="1">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Deskripsi / Sinopsis</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan deskripsi singkat atau sinopsis buku ini..."><?= set_value('deskripsi') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <a href="<?= base_url('buku') ?>" class="btn btn-outline-secondary rounded-pill px-4 me-2">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn rounded-pill px-4" style="background-color: #00b964; color: white; font-weight: 600; transition: 0.3s;">
                            <i class="bi bi-save me-1"></i> Simpan Buku
                        </button>
                    </div>

                </div>
            </div>

        </form>
    </div>
</div>

<script>
    // Script untuk memunculkan preview gambar saat dipilih
    document.getElementById('uploadInput').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            document.getElementById('previewImage').src = URL.createObjectURL(file);
            document.getElementById('coverContainer').style.border = '3px solid #00b964'; // Garis jadi hijau kalau ada foto
        }
    };
</script>