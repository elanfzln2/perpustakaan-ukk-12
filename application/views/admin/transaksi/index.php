<style>
    /* Layout utama agar sejajar sempurna dengan sidebar */
    .dashboard-container {
        margin-left: -30px; 
        padding: 20px 30px;
        min-height: 100vh;
        background-color: #f4f5f7;
    }

    /* Styling Card Tabel agar elegan */
    .table-card {
        background-color: #ffffff;
        border-radius: 16px;
        border: 1px solid #eaeaea;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        overflow: hidden; 
    }

    /* Tombol Utama (Hijau Tema) */
    .btn-tambah {
        background-color: #00b964;
        color: white;
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-tambah:hover {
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

    /* Tombol Aksi di Tabel (Disesuaikan agar sejajar) */
    .btn-action-group {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: nowrap; /* Mencegah tombol turun ke baris baru */
    }
    .btn-kembalikan { background-color: #00b964; color: white; border-radius: 6px; padding: 6px 12px; font-size: 13px; transition: 0.2s; border: none;}
    .btn-kembalikan:hover { background-color: #009e55; color: white; }
    
    .btn-detail { background-color: #00cba9; color: white; border-radius: 6px; padding: 6px 12px; font-size: 13px; transition: 0.2s; border: none;}
    .btn-detail:hover { background-color: #00a88d; color: white; }

    .btn-hapus { background-color: #e74c3c; color: white; border-radius: 6px; padding: 6px 12px; font-size: 13px; transition: 0.2s; border: none;}
    .btn-hapus:hover { background-color: #c0392b; color: white; }

    /* Styling Tabel Internal */
    .table { margin-bottom: 0; font-size: 14px; }
    .table-light th {
        background-color: #f8f9fa;
        color: #636e72;
        font-weight: 600;
        border-bottom: 1px solid #eaeaea;
        padding: 18px 20px;
        white-space: nowrap;
    }
    .table td {
        padding: 18px 20px;
        vertical-align: middle;
        color: #2d3436;
        border-bottom: 1px solid #eaeaea;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr:hover { background-color: #fcfcfc; }
</style>

<div class="dashboard-container">

    <!-- Notifikasi Sukses/Error -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 12px;" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="border-radius: 12px;" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pt-2">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-arrow-left-right me-2" style="color: #00b964;"></i>Kelola Transaksi</h2>
            <p class="text-muted mb-0">Manajemen data peminjaman & pengembalian buku</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-tambah">
                <i class="bi bi-plus-circle me-2 fs-5"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <!-- Card Tabel Transaksi -->
    <div class="table-card">
        
        <!-- Area Filter Pencarian -->
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
            <h6 class="mb-0 fw-bold text-dark d-none d-md-block"><i class="bi bi-list-ul me-2"></i>Daftar Transaksi</h6>
            <div class="search-box position-relative" style="width: 100%; max-width: 350px;">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="searchInput" class="form-control bg-light" placeholder="Cari siswa, NIS, atau judul buku...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="transaksiTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 5%;">No</th>
                        <th style="width: 20%;">Data Anggota</th>
                        <th style="width: 22%;">Data Buku</th>
                        <th style="width: 12%;">Tgl Pinjam</th>
                        <th style="width: 12%;">Batas Kembali</th>
                        <th style="width: 15%;">Status & Denda</th>
                        <th class="text-center" style="width: 14%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transaksi)): ?>
                        <tr id="emptyRow">
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 48px;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data transaksi.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($transaksi as $t): ?>
                        <tr class="data-row">
                            <td class="ps-4 fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <strong class="text-dark d-block mb-1"><?= htmlspecialchars($t['nama']) ?></strong>
                                <span class="badge bg-light text-dark border px-2 py-1">NIS: <?= htmlspecialchars($t['nis']) ?></span>
                            </td>
                            <td>
                                <strong class="text-dark d-block mb-1"><?= htmlspecialchars($t['judul']) ?></strong>
                                <span class="text-muted" style="font-size: 12px;"><i class="bi bi-upc-scan me-1"></i><?= htmlspecialchars($t['kode_buku']) ?></span>
                            </td>
                            <td class="fw-medium text-dark"><?= date('d/m/Y', strtotime($t['tanggal_pinjam'])) ?></td>
                            <td class="fw-medium text-dark"><?= date('d/m/Y', strtotime($t['tanggal_kembali'])) ?></td>
                            <td>
                                <?php 
                                    // Hitung denda real-time jika masih dipinjam & telat
                                    $denda_tampil = 0;
                                    if ($t['status'] == 'dipinjam') {
                                        $tgl_kembali = strtotime($t['tanggal_kembali']);
                                        $sekarang = strtotime(date('Y-m-d'));
                                        if ($sekarang > $tgl_kembali) {
                                            $selisih_hari = floor(($sekarang - $tgl_kembali) / (60 * 60 * 24));
                                            $denda_tampil = $selisih_hari * 1000;
                                        }
                                    } else {
                                        $denda_tampil = $t['denda'];
                                    }
                                ?>

                                <?php if ($t['status'] == 'pending'): ?>
                                    <span class="badge bg-info text-white px-2 py-1 mb-1" style="border-radius: 6px;">
                                        <i class="bi bi-hourglass-split me-1" style="font-size: 10px;"></i>Proses
                                    </span>
                                <?php elseif ($t['status'] == 'dipinjam'): ?>
                                    <?php if ($denda_tampil > 0): ?>
                                        <span class="badge bg-danger px-2 py-1 mb-1" style="border-radius: 6px;">Terlambat</span>
                                        <div class="text-danger fw-bold" style="font-size: 12px;">Rp <?= number_format($denda_tampil, 0, ',', '.') ?> <small>(Berjalan)</small></div>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-2 py-1" style="border-radius: 6px;">Dipinjam</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge mb-1" style="background-color: #00b964; border-radius: 6px; padding: 4px 8px;">Dikembalikan</span>
                                    <?php if ($denda_tampil > 0): ?>
                                        <div class="text-danger fw-bold" style="font-size: 12px;">Rp <?= number_format($denda_tampil, 0, ',', '.') ?></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-action-group">
                                    
                                    <?php if ($t['status'] == 'pending'): ?>
                                        <a href="<?= base_url('transaksi/setujui/' . $t['id']) ?>" class="btn btn-sm" style="background-color: #f39c12; color: white; border-radius: 6px; padding: 6px 12px; font-size: 13px;" onclick="return confirm('Setujui pinjaman ini?')" title="Setujui Pinjaman">
                                            <i class="bi bi-check2-square"></i>
                                        </a>
                                    <?php elseif ($t['status'] == 'dipinjam'): ?>
                                        <a href="<?= base_url('transaksi/konfirmasi/' . $t['id']) ?>" class="btn btn-sm btn-kembalikan" onclick="return confirm('Konfirmasi pengembalian buku?')" title="Kembalikan Buku">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= base_url('transaksi/detail/' . $t['id']) ?>" class="btn btn-sm btn-detail" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('transaksi/hapus/' . $t['id']) ?>" class="btn btn-sm btn-hapus" onclick="return confirm('Yakin ingin menghapus transaksi ini?')" title="Hapus Transaksi">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pesan jika hasil pencarian tidak ditemukan -->
            <div id="noMatchMessage" class="text-center py-5 d-none">
                <i class="bi bi-search text-muted opacity-25" style="font-size: 48px;"></i>
                <p class="text-muted mt-3 mb-0">Data transaksi yang dicari tidak ditemukan.</p>
            </div>
            
        </div>
    </div>

</div>

<!-- Script Filter Pencarian Real-time -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.data-row');
    const noMatchMessage = document.getElementById('noMatchMessage');
    const tableHeader = document.querySelector('#transaksiTable thead');

    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filterValue = this.value.toLowerCase();
            let hasMatch = false;

            tableRows.forEach(function(row) {
                // Mengambil seluruh teks dalam baris (Nama, NIS, Judul, Tanggal, dll)
                let rowText = row.textContent.toLowerCase();
                
                // Menyembunyikan/menampilkan baris sesuai kecocokan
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