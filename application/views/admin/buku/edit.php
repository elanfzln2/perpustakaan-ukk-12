<style>
    .edit-container { padding: 30px; background: #f8f9fa; min-height: 100vh; }
    .form-card { background: #fff; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    
    /* INI BAGIAN YANG KAMU MAU: IKON HIJAU JADI GAMBAR */
    .preview-wrapper { text-align: center; margin-bottom: 40px; }
    .book-cover-preview {
        width: 180px; 
        height: 260px; 
        background: #00b964; 
        border-radius: 15px; 
        display: inline-block; 
        overflow: hidden; 
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        border: 5px solid #fff;
    }
    .book-cover-preview img { width: 100%; height: 100%; object-fit: cover; }
    
    .btn-change-photo {
        background: #e8f8f1;
        color: #00b964;
        border: 1px dashed #00b964;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
    }
    
    .form-label { font-weight: 600; color: #475569; margin-bottom: 8px; font-size: 14px; }
    .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; }
</style>

<div class="edit-container">
    <div class="page-header mb-4">
        <h2 class="fw-bold"><i class="bi bi-pencil-square text-success me-2"></i>Edit Data Buku</h2>
        <p class="text-muted">Perbarui informasi katalog buku perpustakaan</p>
    </div>

    <div class="form-card">
        <form action="<?= base_url('buku/edit/'.$buku['id']) ?>" method="POST" enctype="multipart/form-data">
            
            <div class="preview-wrapper">
                <div class="book-cover-preview">
                    <?php $img = (!empty($buku['gambar'])) ? $buku['gambar'] : 'default.jpg'; ?>
                    <img id="previewImg" src="<?= base_url('uploads/buku/'.$img) ?>">
                </div>
                <div class="mt-3">
                    <h4 class="fw-bold mb-1"><?= $buku['judul'] ?></h4>
                    <p class="text-muted mb-3">Kode: <?= $buku['kode_buku'] ?></p>
                    
                    <label class="btn-change-photo">
                        <i class="bi bi-camera me-2"></i>Ganti Sampul Buku
                        <input type="file" name="gambar" id="fileInput" style="display:none;" accept="image/*">
                    </label>
                </div>
            </div>

            <hr class="my-5" style="opacity: 0.1;">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" class="form-control bg-light" value="<?= $buku['kode_buku'] ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" class="form-control" name="judul" value="<?= $buku['judul'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" class="form-control" name="pengarang" value="<?= $buku['pengarang'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" value="<?= $buku['penerbit'] ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" class="form-control" name="tahun_terbit" value="<?= $buku['tahun_terbit'] ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="kategori" style="border-radius: 10px; padding: 12px;">
                        <option value="Teknologi" <?= $buku['kategori'] == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                        <option value="Novel" <?= $buku['kategori'] == 'Novel' ? 'selected' : '' ?>>Novel</option>
                        <option value="Pendidikan" <?= $buku['kategori'] == 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" value="<?= $buku['stok'] ?>" required>
                </div>
                <div class="col-12 mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="4"><?= $buku['deskripsi'] ?></textarea>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success" style="border-radius: 10px; padding: 12px 30px; font-weight: 600;">Update Data</button>
                <a href="<?= base_url('buku') ?>" class="btn btn-light" style="border-radius: 10px; padding: 12px 30px;">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Preview gambar langsung pas ganti file
    document.getElementById('fileInput').onchange = evt => {
        const [file] = fileInput.files;
        if (file) {
            document.getElementById('previewImg').src = URL.createObjectURL(file);
        }
    }
</script>