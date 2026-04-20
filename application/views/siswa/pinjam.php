<style>
    /* Styling Container Utama Siswa */
    .student-container {
        padding: 30px;
        min-height: 100vh;
        background-color: #f8f9fa; 
    }

    /* Styling Search/Filter Input untuk Siswa */
    .search-box .form-control {
        border-radius: 50px; 
        border: 1px solid #eaeaea;
        padding: 12px 20px 12px 45px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        transition: 0.3s;
        font-size: 14px;
    }
    .search-box .form-control:focus {
        border-color: #00b964;
        box-shadow: 0 0 0 0.25rem rgba(0, 185, 100, 0.15);
    }
    .search-box .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
        z-index: 4;
        font-size: 16px;
    }

    /* Styling Card Modern bergaya E-Library */
    .library-card {
        background-color: #ffffff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 8px 25px rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    
    .library-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 185, 100, 0.15);
    }

    /* Area "Cover" Buku di atas (SUDAH DIUBAH UNTUK GAMBAR) */
    .card-cover-wrapper {
        position: relative;
        height: 220px; /* Ditinggikan sedikit agar cover buku terlihat proporsional */
        background-color: #f1f2f6; /* Warna cadangan jika gambar gagal dimuat */
        width: 100%;
        overflow: hidden;
    }

    /* Badge Kategori Melayang di atas Cover */
    .floating-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.95);
        color: #00b964;
        font-weight: 700;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        backdrop-filter: blur(5px);
        z-index: 2; /* Memastikan badge selalu ada di atas gambar */
    }

    /* Badge Khusus Kode Buku */
    .badge-kode {
        background-color: #f1f2f6;
        color: #576574;
        border-radius: 6px;
        padding: 4px 8px;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 0.5px;
    }

    /* Tombol Pinjam Bulat Kapsul */
    .btn-pinjam {
        background-color: #00b964;
        color: white;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        border: none;
        text-decoration: none;
    }
    .btn-pinjam:hover {
        background-color: #009e55;
        color: white;
        box-shadow: 0 5px 15px rgba(0, 185, 100, 0.3);
    }
</style>

<div class="student-container">

    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-5 pt-1">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-grid-fill me-2" style="color: #00b964;"></i>
                <span style="color: #2d3436;">Katalog Buku</span>
            </h2>
            <p class="text-muted mb-0">Temukan dan pinjam buku favoritmu dari koleksi perpustakaan</p>
        </div>
        
        <div class="mt-3 mt-md-0" style="width: 100%; max-width: 350px;">
            <div class="search-box position-relative">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="searchInput" class="form-control bg-white" placeholder="Cari judul, pengarang, kategori...">
            </div>
        </div>
    </div>

    <div class="row g-4" id="katalogContainer">
        <?php if (empty($buku)): ?>
            <div class="col-12 text-center">
                <div class="library-card p-5 align-items-center justify-content-center" style="min-height: 400px; background: transparent; border: 2px dashed #dcdde1; box-shadow: none;">
                    <i class="bi bi-inbox-fill text-muted opacity-25" style="font-size: 80px;"></i>
                    <h4 class="fw-bold text-dark mt-3">Koleksi Kosong</h4>
                    <p class="text-muted mb-0">Belum ada buku yang tersedia untuk dipinjam saat ini.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($buku as $b): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3 book-item">
                <div class="library-card">
                    
                    <div class="card-cover-wrapper" style="position: relative; height: 220px; background-color: #f1f2f6; overflow: hidden;">
                        
                        <?php if ($b['kategori']): ?>
                            <span class="floating-badge"><?= htmlspecialchars($b['kategori']) ?></span>
                        <?php endif; ?>
                        
                        <?php $foto_buku = (!empty($b['gambar'])) ? $b['gambar'] : 'default.jpg'; ?>
                        
                        <img src="<?= base_url('uploads/buku/' . $foto_buku) ?>" 
                             alt="Cover Buku" 
                             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                        
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-kode"><i class="bi bi-upc-scan me-1"></i><?= htmlspecialchars($b['kode_buku']) ?></span>
                            <?php if ($b['tahun_terbit']): ?>
                                <small class="text-muted fw-medium"><i class="bi bi-calendar3 me-1"></i><?= $b['tahun_terbit'] ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="fw-bold text-dark mb-1" style="font-size: 1.15rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                            <?= htmlspecialchars($b['judul']) ?>
                        </h5>
                        <p class="text-muted small mb-3">
                            Karya <span class="fw-bold text-dark"><?= htmlspecialchars($b['pengarang']) ?></span>
                        </p>

                        <?php if ($b['deskripsi']): ?>
                            <p class="text-muted mb-0 flex-grow-1" style="font-size: 13px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                                <?= htmlspecialchars($b['deskripsi']) ?>
                            </p>
                        <?php else: ?>
                            <p class="text-muted opacity-50 fst-italic mb-0 flex-grow-1" style="font-size: 13px;">Belum ada sinopsis.</p>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <hr class="mt-0 mb-3" style="border-color: #f1f2f6;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Ketersediaan</small>
                                <?php if ($b['stok'] > 0): ?>
                                    <strong style="color: #00b964;"><i class="bi bi-check-circle-fill me-1"></i><?= $b['stok'] ?> Tersedia</strong>
                                <?php else: ?>
                                    <strong class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Habis</strong>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($b['stok'] > 0): ?>
                                <a href="<?= base_url('siswa/ajukan_pinjaman/' . $b['id']) ?>" class="btn btn-pinjam" onclick="return confirm('Ajukan pinjaman untuk buku <?= htmlspecialchars(addslashes($b['judul'])) ?>? Menunggu persetujuan Admin.')">
                                    Ajukan Pinjaman
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary text-white" style="border-radius: 50px; padding: 8px 20px; font-size: 14px; font-weight: 600; border: none;" disabled>
                                    Kosong
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                </div>
            </div>
            <?php endforeach; ?>
            
            <div id="noMatchMessage" class="col-12 text-center py-5 d-none">
                <div class="library-card p-5 align-items-center justify-content-center" style="min-height: 300px; background: transparent; border: 2px dashed #dcdde1; box-shadow: none;">
                    <i class="bi bi-search text-muted opacity-25" style="font-size: 60px;"></i>
                    <h5 class="fw-bold text-dark mt-3">Buku Tidak Ditemukan</h5>
                    <p class="text-muted mb-0">Coba gunakan kata kunci lain seperti judul, pengarang, atau kategori.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const bookItems = document.querySelectorAll('.book-item');
    const noMatchMessage = document.getElementById('noMatchMessage');

    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filterValue = this.value.toLowerCase();
            let hasMatch = false;

            bookItems.forEach(function(item) {
                // Mengambil seluruh teks di dalam card buku (Judul, Pengarang, Kategori, Kode, Deskripsi)
                let cardText = item.textContent.toLowerCase();
                
                // Menampilkan/menyembunyikan card sesuai kecocokan
                if (cardText.indexOf(filterValue) > -1) {
                    item.style.display = '';
                    hasMatch = true;
                } else {
                    item.style.display = 'none';
                }
            });

            // Tampilkan pesan "Tidak ditemukan" jika tak ada yang cocok
            if (!hasMatch && bookItems.length > 0) {
                noMatchMessage.classList.remove('d-none');
            } else {
                noMatchMessage.classList.add('d-none');
            }
        });
    }
});
</script>