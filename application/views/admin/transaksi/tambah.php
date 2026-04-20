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
    margin-bottom: 0;
}

/* CARD */
.form-card {
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    padding: 30px;
}

/* LABEL */
.form-label {
    font-weight: 600;
    color: #475569;
    font-size: 14px;
}

/* INPUT */
.form-control, .form-select {
    border-radius: 10px;
    padding: 10px 12px;
}

.form-control:focus, .form-select:focus {
    border-color: #00b964;
    box-shadow: 0 0 0 0.2rem rgba(0,185,100,0.15);
}

/* BUTTON */
.btn-simpan {
    background: #00b964;
    color: white;
    border-radius: 10px;
    padding: 12px 20px;
    font-weight: 600;
}

.btn-simpan:hover {
    background: #009e55;
    transform: translateY(-2px);
}

.btn-kembali {
    background: #e2e8f0;
    color: #475569;
    border-radius: 10px;
    padding: 12px 20px;
    font-weight: 600;
}

.btn-kembali:hover {
    background: #cbd5e1;
}

/* SMALL TEXT */
.text-hint {
    font-size: 12px;
    color: #94a3b8;
}

</style>

<div class="dashboard-container">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h2>
            <i class="bi bi-plus-circle-fill me-2 text-success"></i>
            Transaksi Peminjaman Baru
        </h2>
        <p>Buat transaksi peminjaman buku baru untuk anggota</p>
    </div>

    <!-- FORM -->
    <div class="form-card">
        <form action="<?= base_url('transaksi/tambah') ?>" method="post">

            <div class="row">

                <!-- ANGGOTA -->
                <div class="col-md-6 mb-4">
                    <label class="form-label">Pilih Anggota</label>
                    <select class="form-select" name="id_anggota" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggota as $a): ?>
                            <option value="<?= $a['id'] ?>">
                                <?= $a['nis'] ?> - <?= $a['nama'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- BUKU -->
                <div class="col-md-6 mb-4">
                    <label class="form-label">Pilih Buku</label>
                    <select class="form-select" name="id_buku" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php foreach ($buku as $b): ?>
                            <option value="<?= $b['id'] ?>" <?= $b['stok'] <= 0 ? 'disabled' : '' ?>>
                                <?= $b['judul'] ?> (<?= $b['stok'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="row">

                <!-- TANGGAL PINJAM -->
                <div class="col-md-6 mb-4">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control" name="tanggal_pinjam"
                        value="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- TANGGAL KEMBALI -->
                <div class="col-md-6 mb-4">
                    <label class="form-label">Batas Pengembalian</label>
                    <input type="date" class="form-control" name="tanggal_kembali"
                        value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>

                    <span class="text-hint">
                        Default 7 hari peminjaman
                    </span>
                </div>

            </div>

            <hr>

            <!-- BUTTON -->
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-simpan">
                    <i class="bi bi-check-circle me-2"></i>Simpan
                </button>

                <a href="<?= base_url('transaksi') ?>" class="btn btn-kembali">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>