<style>
    /* CONTAINER */
    .dashboard-container {
        margin-left: -30px;
        padding: 30px;
        min-height: 100vh;
        background: #f1f5f9;
    }

    /* HEADER */
    .page-header h2 {
        font-weight: 700;
        color: #1e293b;
    }

    .page-header p {
        color: #64748b;
    }

    /* CARD */
    .form-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        padding: 30px;
    }

    /* ALERT */
    .alert-custom {
        border-radius: 12px;
        background: #ecfdf5;
        color: #065f46;
        border: none;
    }

    /* INPUT */
    .form-control {
        border-radius: 10px;
        padding: 10px 12px;
    }

    .form-control:focus {
        border-color: #00b964;
        box-shadow: 0 0 0 0.2rem rgba(0,185,100,0.15);
    }

    /* LABEL */
    .form-label {
        font-weight: 600;
        color: #475569;
    }

    /* BUTTON */
    .btn-simpan {
        background: #00b964;
        color: white;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }

    .btn-simpan:hover {
        background: #009e55;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 185, 100, 0.2);
    }

    .btn-kembali {
        background: #e2e8f0;
        color: #475569;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
    }

    .btn-kembali:hover {
        background: #cbd5e1;
        color: #1e293b;
    }
</style>

<div class="dashboard-container">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h2>
            <i class="bi bi-person-plus me-2 text-success"></i>
            Tambah Anggota Baru
        </h2>
        <p>Tambahkan akun anggota baru untuk akses perpustakaan</p>
    </div>

    <!-- CARD -->
    <div class="form-card">

        <!-- ALERT DIUBAH -->
        <div class="alert alert-custom mb-4">
            <i class="bi bi-shield-lock me-2"></i>
            Silakan buat <strong>Password</strong> yang akan digunakan siswa untuk login ke sistem.
        </div>

        <form action="<?= base_url('anggota/tambah') ?>" method="post">

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">NIS <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nis" value="<?= set_value('nis') ?>" placeholder="Nomor Induk Siswa" required>
                    <?= form_error('nis', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="kelas" placeholder="Contoh: XII RPL 1" value="<?= set_value('kelas') ?>" required>
                    <?= form_error('kelas', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama" placeholder="Nama lengkap siswa" value="<?= set_value('nama') ?>" required>
                <?= form_error('nama', '<small class="text-danger mt-1 d-block">', '</small>') ?>
            </div>

            <div class="mb-4">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="2" placeholder="Alamat tempat tinggal"><?= set_value('alamat') ?></textarea>
            </div>

            <!-- BARIS BARU UNTUK TELEPON DAN PASSWORD -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" name="telepon" placeholder="Contoh: 0812..." value="<?= set_value('telepon') ?>">
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Password Login <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" placeholder="Buat password minimal 6 karakter" required>
                    <?= form_error('password', '<small class="text-danger mt-1 d-block">', '</small>') ?>
                </div>
            </div>

            <hr class="my-4 border-light">

            <!-- BUTTON -->
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-simpan">
                    <i class="bi bi-save me-2"></i>Simpan Data
                </button>

                <a href="<?= base_url('anggota') ?>" class="btn btn-kembali">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>