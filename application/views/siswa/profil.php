<style>
    .student-container { padding: 30px; min-height: 100vh; background-color: #f4f5f7; }
    .profile-card { background-color: #ffffff; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; max-width: 800px; margin: 0 auto; }
    .profile-header { background: linear-gradient(135deg, #00cba9 0%, #00b964 100%); padding: 40px 20px; text-align: center; color: white; }
    .profile-avatar { width: 120px; height: 120px; background-color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 50px; color: #00b964; box-shadow: 0 8px 20px rgba(0,0,0,0.1); border: 5px solid rgba(255,255,255,0.2); margin-bottom: 15px; }
    .profile-body { padding: 40px; }
    .info-group { margin-bottom: 25px; border-bottom: 1px solid #f1f2f6; padding-bottom: 15px; }
    .info-label { font-size: 12px; color: #a0aec0; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; margin-bottom: 5px; }
    .info-value { font-size: 16px; color: #2d3436; font-weight: 600; }
    
    /* Styling Tombol Edit (Tombol cetak kartu sudah dihapus) */
    .btn-edit-profil { background-color: #00b964; color: white; border-radius: 10px; padding: 14px 30px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s; border: none; width: 100%; max-width: 300px; }
    .btn-edit-profil:hover { background-color: #009e55; color: white; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 185, 100, 0.2); }
</style>

<div class="student-container">
    <div class="d-flex align-items-center mb-4 pt-1 justify-content-center">
        <h2 class="fw-bold mb-1 text-center">
            <i class="bi bi-person-badge me-2" style="color: #00b964;"></i>
            <span style="color: #2d3436;">Profil Saya</span>
        </h2>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show text-center" style="max-width: 800px; margin: 0 auto 20px; border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar" style="overflow: hidden; padding: 0; background-color: #f8f9fa;">
    <?php $foto_profil = !empty($siswa['foto']) ? $siswa['foto'] : 'default_profil.png'; ?>
    <img src="<?= base_url('uploads/profil/' . $foto_profil) ?>" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover;">
</div>
            <h3 class="fw-bold mb-1"><?= htmlspecialchars($siswa['nama']) ?></h3>
            <p class="mb-0 opacity-75 fw-medium">Siswa Kelas <?= htmlspecialchars($siswa['kelas']) ?></p>
        </div>

        <div class="profile-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-group">
                        <div class="info-label"><i class="bi bi-upc-scan me-2"></i>Nomor Induk Siswa (NIS)</div>
                        <div class="info-value"><span class="badge" style="background-color: #e8f8f1; color: #00b964; font-size: 14px; padding: 6px 12px;"><?= htmlspecialchars($siswa['nis']) ?></span></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label"><i class="bi bi-telephone me-2"></i>Nomor Telepon</div>
                        <div class="info-value"><?= !empty($siswa['telepon']) ? htmlspecialchars($siswa['telepon']) : '<span class="text-muted fst-italic">Belum diisi</span>' ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-group">
                        <div class="info-label"><i class="bi bi-geo-alt me-2"></i>Alamat Lengkap</div>
                        <div class="info-value" style="line-height: 1.6;"><?= !empty($siswa['alamat']) ? htmlspecialchars($siswa['alamat']) : '<span class="text-muted fst-italic">Belum diisi</span>' ?></div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 d-flex justify-content-center">
                <button type="button" class="btn-edit-profil" data-bs-toggle="modal" data-bs-target="#editProfilModal">
                    <i class="bi bi-pencil-square fs-5 me-2"></i> Edit Profil
                </button>
            </div>
            
        </div>
    </div>
</div>

<div class="modal fade" id="editProfilModal" tabindex="-1" aria-labelledby="editProfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #eaeaea; padding: 20px 25px;">
                <h5 class="modal-title fw-bold" id="editProfilLabel"><i class="bi bi-pencil-square me-2 text-success"></i>Edit Data Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
           <form action="<?= base_url('peminjaman/update_profil') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body" style="padding: 25px;">

                                    <div class="mb-3">
    <label class="form-label text-muted fw-bold small">Foto Profil</label>
    <input type="file" class="form-control" name="foto_profil" accept="image/png, image/jpeg, image/jpg">
    <small class="text-muted" style="font-size: 11px;">Maksimal 2MB. Format: JPG/JPEG/PNG.</small>
</div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold small">Nomor Induk Siswa (NIS)</label>
                        <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($siswa['nis']) ?>" readonly style="cursor: not-allowed;">
                        <small class="text-danger" style="font-size: 11px;">* NIS tidak dapat diubah oleh siswa.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold small">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold small">Kelas</label>
                        <input type="text" class="form-control" name="kelas" value="<?= htmlspecialchars($siswa['kelas']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold small">Nomor Telepon / WhatsApp</label>
                        <input type="text" class="form-control" name="telepon" value="<?= htmlspecialchars($siswa['telepon']) ?>" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold small">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkapmu"><?= htmlspecialchars($siswa['alamat']) ?></textarea>
                    </div>
                </div>
                
                <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #eaeaea; padding: 15px 25px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-success" style="border-radius: 8px; background-color: #00b964; border: none;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>