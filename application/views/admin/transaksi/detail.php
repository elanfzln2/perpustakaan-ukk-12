<style>
    /* Mengikuti layout margin dari Sidebar Admin */
    .dashboard-container {
        margin-left: -30px; 
        padding: 30px;
        min-height: 100vh;
        background-color: #f4f5f7;
    }

    /* Styling Card Tiket Terpadu */
    .ticket-card {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #eaeaea;
        overflow: hidden;
    }

    /* Kotak Info Internal (Buku & Anggota) */
    .info-box {
        background-color: #fcfcfc;
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        padding: 24px;
        height: 100%;
        transition: 0.3s;
    }
    .info-box:hover {
        border-color: #00b964;
        background-color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 185, 100, 0.05);
    }

    .info-label {
        font-size: 13px;
        color: #a0aec0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .info-value {
        font-size: 16px;
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 16px;
    }

    /* Styling Tombol Aksi di Atas */
    .btn-konfirmasi {
        background-color: #00b964; color: white; border-radius: 8px; padding: 10px 20px; font-weight: 600; border: none; transition: 0.3s;
    }
    .btn-konfirmasi:hover { background-color: #009e55; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 185, 100, 0.3); }
    
    .btn-kembali {
        background-color: #009e55; color: #ffffff; border-radius: 8px; padding: 10px 20px; font-weight: 600; border: none; transition: 0.3s;
    }
    .btn-kembali:hover { background-color: #cbd5e1; color: #1e293b; }

    /* Alert Denda */
    .penalty-alert {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5253 100%);
        color: white;
        padding: 20px;
        text-align: center;
    }
</style>

<div class="dashboard-container">

    <!-- Header Halaman & Tombol Aksi -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pt-1">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-receipt me-2" style="color: #00b964;"></i>
                <span style="color: #2d3436;">Detail Transaksi</span>
            </h2>
            <p class="text-muted mb-0">Nomor Referensi Transaksi: <strong class="text-dark">#TRX-<?= str_pad($transaksi['id'], 4, '0', STR_PAD_LEFT) ?></strong></p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="<?= base_url('transaksi') ?>" class="btn btn-kembali d-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <?php if ($transaksi['status'] == 'dipinjam'): ?>
                <a href="<?= base_url('transaksi/konfirmasi/' . $transaksi['id']) ?>" class="btn btn-konfirmasi d-flex align-items-center" onclick="return confirm('Konfirmasi bahwa buku ini telah dikembalikan oleh siswa?')">
                    <i class="bi bi-check2-circle me-2 fs-5"></i>Tandai Dikembalikan
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tiket Transaksi Terpadu -->
    <div class="ticket-card">
        
        <!-- Bagian 1: Timeline / Waktu (Atas) -->
        <div class="row g-0 border-bottom" style="background-color: #ffffff;">
            <!-- Tanggal Pinjam -->
            <div class="col-md-4 p-4 border-end text-center d-flex flex-column justify-content-center">
                <i class="bi bi-calendar-check text-muted mb-2 fs-4"></i>
                <span class="info-label">Tanggal Pinjam</span>
                <h4 class="fw-bold text-dark mb-0"><?= date('d F Y', strtotime($transaksi['tanggal_pinjam'])) ?></h4>
            </div>
            
            <!-- Batas Kembali -->
            <div class="col-md-4 p-4 border-end text-center d-flex flex-column justify-content-center">
                <i class="bi bi-calendar-x text-muted mb-2 fs-4"></i>
                <span class="info-label">Batas Pengembalian</span>
                <h4 class="fw-bold text-dark mb-0"><?= date('d F Y', strtotime($transaksi['tanggal_kembali'])) ?></h4>
            </div>
            
            <!-- Status Akhir -->
            <div class="col-md-4 p-4 text-center d-flex flex-column justify-content-center" style="background-color: #fafbfc;">
                <span class="info-label mb-2">Status Saat Ini</span>
                <div>
                    <?php if ($transaksi['status'] == 'dipinjam'): ?>
                        <?php if (strtotime($transaksi['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                            <span class="badge bg-danger px-4 py-2 fs-6 rounded-pill shadow-sm"><i class="bi bi-exclamation-triangle me-2"></i>Terlambat</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark px-4 py-2 fs-6 rounded-pill shadow-sm"><i class="bi bi-hourglass-split me-2"></i>Sedang Dipinjam</span>
                        <?php endif; ?>
                        <div class="mt-2 text-muted" style="font-size: 12px;">Belum dikembalikan</div>
                    <?php else: ?>
                        <span class="badge px-4 py-2 fs-6 rounded-pill shadow-sm" style="background-color: #00b964;"><i class="bi bi-check-circle me-2"></i>Telah Dikembalikan</span>
                        <div class="mt-2 text-success fw-bold" style="font-size: 13px;">Pada: <?= date('d M Y', strtotime($transaksi['tanggal_dikembalikan'])) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Info Peminjam & Buku (Bawah) -->
        <div class="row p-4 g-4" style="background-color: #ffffff;">
            
            <!-- Kolom Kiri: Peminjam -->
            <div class="col-md-6">
                <div class="info-box">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-light rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-person-badge fs-4" style="color: #00cba9;"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Data Peminjam</h5>
                    </div>
                    
                    <div class="info-label">Nomor Induk Siswa (NIS)</div>
                    <div class="info-value"><span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($transaksi['nis']) ?></span></div>
                    
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value"><?= htmlspecialchars($transaksi['nama']) ?></div>
                    
                    <div class="info-label mb-1">Kelas</div>
                    <div class="info-value mb-0"><?= htmlspecialchars($transaksi['kelas']) ?></div>
                </div>
            </div>

            <!-- Kolom Kanan: Buku -->
            <div class="col-md-6">
                <div class="info-box">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-light rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="bi bi-book fs-4" style="color: #00b964;"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Data Buku</h5>
                    </div>
                    
                    <div class="info-label">Kode Buku</div>
                    <div class="info-value"><span class="badge" style="background-color: #e8f8f1; color: #00b964; border: 1px solid #00b964;"><?= htmlspecialchars($transaksi['kode_buku']) ?></span></div>
                    
                    <div class="info-label">Judul Buku</div>
                    <div class="info-value"><?= htmlspecialchars($transaksi['judul']) ?></div>
                    
                    <div class="info-label mb-1">Pengarang</div>
                    <div class="info-value mb-0"><?= htmlspecialchars($transaksi['pengarang']) ?></div>
                </div>
            </div>

        </div>

        <!-- Bagian 3: Alert Denda Keterlambatan (Live / Real-time) -->
        <?php 
            // Kalkulator Mini Real-time
            $denda_tampil = 0;
            if ($transaksi['status'] == 'dipinjam') {
                $tgl_kembali = strtotime($transaksi['tanggal_kembali']);
                $sekarang = strtotime(date('Y-m-d'));
                if ($sekarang > $tgl_kembali) {
                    $selisih_hari = floor(($sekarang - $tgl_kembali) / (60 * 60 * 24));
                    $denda_tampil = $selisih_hari * 1000; // Denda Rp 1.000 per hari
                }
            } else {
                // Kalau sudah dikembalikan, ambil data denda final dari database
                $denda_tampil = $transaksi['denda'];
            }
        ?>

        <?php if ($denda_tampil > 0): ?>
            <div class="penalty-alert">
                <i class="bi bi-exclamation-octagon fs-1 mb-2 d-block opacity-75"></i>
                <h5 class="fw-bold mb-1">
                    Denda Keterlambatan <?= $transaksi['status'] == 'dipinjam' ? '<span class="badge bg-white text-danger ms-2 fs-6">Berjalan</span>' : '' ?>
                </h5>
                <p class="mb-0 opacity-75" style="font-size: 14px;">
                    <?= $transaksi['status'] == 'dipinjam' ? 'Buku ini belum dikembalikan dan denda akan terus bertambah setiap hari.' : 'Buku dikembalikan melewati batas waktu yang ditentukan.' ?>
                </p>
                <h2 class="fw-bold mt-3 mb-0">Rp <?= number_format($denda_tampil, 0, ',', '.') ?></h2>
            </div>
        <?php endif; ?>

    </div>

</div>