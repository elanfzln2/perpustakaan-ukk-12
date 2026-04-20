<style>
    /* Styling Container Utama (Disesuaikan untuk Siswa) */
    .student-container {
        padding: 30px;
        min-height: 100vh;
        background-color: #f4f5f7;
    }

    /* Styling Card Tabel agar lebih lega dan elegan */
    .table-card {
        background-color: #ffffff;
        border-radius: 16px;
        border: 1px solid #eaeaea;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        overflow: hidden; 
    }

    /* Tombol Utama (Hijau Tema) */
    .btn-pinjam-sekarang {
        background-color: #00b964;
        color: white;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }
    .btn-pinjam-sekarang:hover {
        background-color: #009e55;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 185, 100, 0.3);
    }

    /* Styling Search/Filter Input */
    .search-box .form-control {
        border-radius: 8px;
        border: 1px solid #eaeaea;
        padding: 10px 15px 10px 40px;
        box-shadow: none;
        transition: 0.3s;
    }
    .search-box .form-control:focus {
        border-color: #00b964;
        box-shadow: 0 0 0 0.25rem rgba(0, 185, 100, 0.15);
    }
    .search-box .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
        z-index: 4;
    }

    /* Styling Tabel Internal */
    .table { margin-bottom: 0; font-size: 14px; }
    .table-light th {
        background-color: #f8f9fa;
        color: #636e72;
        font-weight: 600;
        border-bottom: 1px solid #eaeaea;
        padding: 16px 20px;
        white-space: nowrap;
    }
    .table td {
        padding: 16px 20px;
        vertical-align: middle;
        color: #2d3436;
        border-bottom: 1px solid #eaeaea;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr:hover { background-color: #fcfcfc; }
</style>

<div class="student-container">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pt-1">
        <div>
             <h2 class="fw-bold mb-1">
              <i class="bi bi-clock-history me-2" style="color: #00b964;"></i>
              <span style="color: #2d3436;">Riwayat Peminjaman</span>
             </h2>    
            <p class="text-muted mb-0">Daftar buku yang pernah dan sedang kamu pinjam</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <?php if (!empty($riwayat)): ?>
                <a href="<?= base_url('peminjaman/cetak_riwayat') ?>" target="_blank" class="btn" style="background-color: #2d3436; color: white; border-radius: 8px; padding: 12px 20px; font-weight: 600;">
                    <i class="bi bi-printer me-2 fs-5"></i> Cetak Riwayat
                </a>
            <?php endif; ?>

            <a href="<?= base_url('peminjaman') ?>" class="btn btn-pinjam-sekarang">
                <i class="bi bi-book me-2 fs-5"></i> Pinjam Buku
            </a>
        </div>
    </div>

    <div class="table-card">
        <?php if (empty($riwayat)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 55px;"></i>
                <h5 class="fw-bold text-dark mt-3">Belum Ada Riwayat</h5>
                <p class="text-muted mb-4">Kamu belum pernah meminjam buku dari perpustakaan.</p>
                <a href="<?= base_url('peminjaman') ?>" class="btn btn-pinjam-sekarang">Pinjam Buku Sekarang</a>
            </div>
        <?php else: ?>
            
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="mb-0 fw-bold text-dark d-none d-md-block"><i class="bi bi-list-ul me-2"></i>Daftar Riwayat</h6>
                <div class="search-box position-relative" style="width: 100%; max-width: 350px;">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control bg-light" placeholder="Cari judul buku, pengarang, kode...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="riwayatTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th style="width: 35%;">Informasi Buku</th>
                            <th style="width: 15%;">Tgl Pinjam</th>
                            <th style="width: 15%;">Batas Kembali</th>
                            <th style="width: 15%;">Status</th>
                            <th class="text-end pe-4" style="width: 15%;">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($riwayat as $r): ?>
                        <tr class="data-row">
                            <td class="ps-4 fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <strong class="text-dark d-block mb-1"><?= htmlspecialchars($r['judul']) ?></strong>
                                <span class="text-muted" style="font-size: 12px;"><i class="bi bi-upc-scan me-1"></i><?= htmlspecialchars($r['kode_buku']) ?> &nbsp;|&nbsp; <i class="bi bi-person me-1"></i><?= htmlspecialchars($r['pengarang']) ?></span>
                            </td>
                            <td class="fw-medium text-dark"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                            <td class="fw-medium text-dark"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></td>
                         <td>
                                <?php if ($r['status'] == 'pending'): ?>
                                    <span class="badge bg-info text-white px-2 py-1" style="border-radius: 6px;">
                                        <i class="bi bi-hourglass-split me-1" style="font-size: 10px;"></i>Proses
                                    </span>
                                <?php elseif ($r['status'] == 'dipinjam'): ?>
                                    <?php if (strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                        <span class="badge bg-danger px-2 py-1" style="border-radius: 6px;">Terlambat</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-2 py-1" style="border-radius: 6px;">Dipinjam</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge" style="background-color: #00b964; border-radius: 6px; padding: 4px 8px;">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <?php 
                                    // Kalkulator Mini Real-time untuk Siswa
                                    $denda_siswa = 0;
                                    if ($r['status'] == 'dipinjam' && strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))) {
                                        $selisih = floor((strtotime(date('Y-m-d')) - strtotime($r['tanggal_kembali'])) / (60 * 60 * 24));
                                        $denda_siswa = $selisih * 1000;
                                    } else {
                                        $denda_siswa = $r['denda'];
                                    }
                                ?>
                                
                                <?php if ($denda_siswa > 0): ?>
                                    <span class="text-danger fw-bold d-block">Rp <?= number_format($denda_siswa, 0, ',', '.') ?></span>
                                    <?php if ($r['status'] == 'dipinjam'): ?>
                                        <small class="text-muted d-block mt-1" style="font-size: 11px; font-style: italic;">(Berjalan)</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div id="noMatchMessage" class="text-center py-5 d-none">
                    <i class="bi bi-search text-muted opacity-25" style="font-size: 48px;"></i>
                    <p class="text-muted mt-3 mb-0">Riwayat buku yang dicari tidak ditemukan.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.data-row');
    const noMatchMessage = document.getElementById('noMatchMessage');
    const tableHeader = document.querySelector('#riwayatTable thead');

    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filterValue = this.value.toLowerCase();
            let hasMatch = false;

            tableRows.forEach(function(row) {
                // Mengambil teks dari informasi buku (Judul, Pengarang, Kode, dll)
                let rowText = row.textContent.toLowerCase();
                
                if (rowText.indexOf(filterValue) > -1) {
                    row.style.display = '';
                    hasMatch = true;
                } else {
                    row.style.display = 'none';
                }
            });

            // Tampilkan pesan "Tidak ditemukan" jika tak ada yang cocok
            if (!hasMatch && tableRows.length > 0) {
                noMatchMessage.classList.remove('d-none');
                tableHeader.style.display = 'none'; 
            } else {
                noMatchMessage.classList.add('d-none');
                tableHeader.style.display = ''; 
            }
        });
    }
});
</script>