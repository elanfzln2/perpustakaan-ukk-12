<style>
    /* Mengikuti layout margin dari Sidebar Admin */
    .dashboard-container {
        margin-left: -30px; 
        padding: 30px;
        min-height: 100vh;
        background-color: #f4f5f7;
    }

    /* Styling Card Formulir */
    .form-card {
        background-color: #ffffff;
        border-radius: 16px;
        border: 1px solid #eaeaea;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        padding: 30px;
    }

    /* Styling Input Focus */
    .form-control:focus, .form-select:focus {
        border-color: #00b964;
        box-shadow: 0 0 0 0.25rem rgba(0, 185, 100, 0.15);
    }
    
    .form-label {
        font-weight: 600;
        color: #4a5568;
        font-size: 14px;
        margin-bottom: 8px;
    }

    /* Tombol Simpan (Tema Hijau) */
    .btn-simpan {
        background-color: #00b964;
        color: white;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
    }
    .btn-simpan:hover {
        background-color: #009e55;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 185, 100, 0.3);
    }

    /* Tombol Kembali (Abu-abu terang) */
    .btn-kembali {
        background-color: #e2e8f0;
        color: #475569;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-kembali:hover {
        background-color: #cbd5e1;
        color: #1e293b;
    }

    /* TAMBAHAN: Tombol Cetak Kartu (Tema Biru) */
    .btn-cetak-kartu {
        background-color: #3b82f6;
        color: white;
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80%; /* Agar tidak terlalu lebar */
    }
    .btn-cetak-kartu:hover {
        background-color: #2563eb;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }
    
    /* Pemisah vertikal untuk tampilan Desktop */
    @media (min-width: 992px) {
        .profile-divider {
            border-right: 2px dashed #eaeaea;
        }
    }
</style>

<div class="dashboard-container">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pt-1">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-person-lines-fill me-2" style="color: #00b964;"></i>
                <span style="color: #2d3436;">Edit Data Anggota</span>
            </h2>
            <p class="text-muted mb-0">Memperbarui informasi profil anggota perpustakaan</p>
        </div>
    </div>

    <div class="form-card">
        <div class="row g-4">
            
            <div class="col-lg-4 profile-divider pe-lg-4 mb-4 mb-lg-0 text-center d-flex flex-column align-items-center justify-content-center">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 130px; height: 130px; border: 4px solid #e8f8f1; overflow: hidden; padding: 0;">
    <?php $foto_profil = (!empty($anggota['foto'])) ? $anggota['foto'] : 'default_profil.png'; ?>
    <img src="<?= base_url('uploads/profil/' . $foto_profil) ?>" alt="Foto Anggota" style="width: 100%; height: 100%; object-fit: cover;">
</div>
                <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($anggota['nama']) ?></h4>
                <p class="text-muted mb-3"><i class="bi bi-mortarboard me-2"></i>Siswa Kelas <?= htmlspecialchars($anggota['kelas']) ?></p>
                <span class="badge px-3 py-2" style="background-color: #00b964; font-size: 14px;">
                    NIS: <?= htmlspecialchars($anggota['nis']) ?>
                </span>

                <div class="mt-4 w-100">
                    <hr style="border-color: #eaeaea; width: 80%; margin: 0 auto 20px;">
                    <a href="<?= base_url('anggota/cetak_kartu/' . $anggota['id']) ?>" target="_blank" class="btn-cetak-kartu">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Kartu
                    </a>
                    <p class="text-muted mt-2" style="font-size: 11px;">*Membuka halaman cetak di tab baru</p>
                </div>
            </div>

            <div class="col-lg-8 ps-lg-4">
                <form action="<?= base_url('anggota/edit/' . $anggota['id']) ?>" method="post">
                    
                    <h5 class="fw-bold mb-3" style="color: #2d3436;"><i class="bi bi-info-circle me-2 text-muted"></i>Informasi Utama</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Induk Siswa (NIS)</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($anggota['nis']) ?>" disabled>
                            <small class="text-muted" style="font-size: 12px;"><i class="bi bi-lock me-1"></i>NIS tidak dapat diubah.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas Saat Ini <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="kelas" value="<?= set_value('kelas', $anggota['kelas']) ?>" required placeholder="Contoh: X RPL 1">
                            <?= form_error('kelas', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" value="<?= set_value('nama', $anggota['nama']) ?>" required placeholder="Masukkan nama lengkap siswa">
                        <?= form_error('nama', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                    </div>

                    <hr style="border-color: #eaeaea;" class="my-4">
                    <h5 class="fw-bold mb-3" style="color: #2d3436;"><i class="bi bi-telephone me-2 text-muted"></i>Kontak & Alamat</h5>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" class="form-control" name="telepon" value="<?= set_value('telepon', $anggota['telepon']) ?>" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Rumah</label>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap"><?= set_value('alamat', $anggota['alamat']) ?></textarea>
                    </div>

                    <div class="d-flex gap-3 pt-2">
                        <button type="submit" class="btn btn-simpan">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="<?= base_url('anggota') ?>" class="btn btn-kembali">
                            <i class="bi bi-arrow-left me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
            
        </div>
    </div>

</div>