<style>
    /* Menyamakan layout margin dengan Dashboard Utama agar sejajar sempurna */
    .dashboard-container {
        margin-left: -30px; 
        padding: 20px 30px;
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

    /* Tombol Aksi di Tabel */
    .btn-edit {
        background-color: #f39c12; color: white; border-radius: 6px; padding: 6px 12px; transition: 0.2s;
    }
    .btn-edit:hover { background-color: #e67e22; color: white; }

    .btn-hapus {
        background-color: #e74c3c; color: white; border-radius: 6px; padding: 6px 12px; transition: 0.2s;
    }
    .btn-hapus:hover { background-color: #c0392b; color: white; }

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
    .table { margin-bottom: 0; }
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
            <h2 class="fw-bold mb-1"><i class="bi bi-people me-2" style="color: #00b964;"></i>Kelola Data Anggota</h2>
            <p class="text-muted mb-0">Manajemen data anggota perpustakaan</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="<?= base_url('anggota/tambah') ?>" class="btn btn-tambah">
                <i class="bi bi-person-plus me-2 fs-5"></i> Tambah Anggota Baru
            </a>
        </div>
    </div>

    <!-- Card Tabel Data Anggota -->
    <div class="table-card">
        
        <!-- Area Filter Pencarian -->
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
            <h6 class="mb-0 fw-bold text-dark d-none d-md-block"><i class="bi bi-list-ul me-2"></i>Daftar Anggota</h6>
            <div class="search-box position-relative" style="width: 100%; max-width: 350px;">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="searchInput" class="form-control bg-light" placeholder="Cari nama, NIS, atau kelas...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="anggotaTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 5%;">No</th>
                        <th style="width: 15%;">NIS</th>
                        <th style="width: 30%;">Nama Lengkap</th>
                        <th style="width: 15%;">Kelas</th>
                        <th style="width: 20%;">Telepon</th>
                        <th class="text-center" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggota)): ?>
                        <tr id="emptyRow">
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 48px;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data anggota.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($anggota as $a): ?>
                        <tr class="data-row">
                            <td class="ps-4 fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <span class="badge" style="background-color: #00b964; padding: 6px 10px; font-size: 12px;"><?= htmlspecialchars($a['nis']) ?></span>
                            </td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($a['nama']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($a['kelas']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($a['telepon'] ?: '-') ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('anggota/edit/' . $a['id']) ?>" class="btn btn-sm btn-edit" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('anggota/hapus/' . $a['id']) ?>" class="btn btn-sm btn-hapus" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus anggota ini?')">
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
                <p class="text-muted mt-3 mb-0">Anggota yang kamu cari tidak ditemukan.</p>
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
    const tableHeader = document.querySelector('#anggotaTable thead');

    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filterValue = this.value.toLowerCase();
            let hasMatch = false;

            tableRows.forEach(function(row) {
                // Mengambil seluruh teks di dalam baris tersebut
                let rowText = row.textContent.toLowerCase();
                
                // Jika teks baris mengandung kata yang diketik, tampilkan. Jika tidak, sembunyikan.
                if (rowText.indexOf(filterValue) > -1) {
                    row.style.display = '';
                    hasMatch = true;
                } else {
                    row.style.display = 'none';
                }
            });

            // Tampilkan pesan "Tidak ditemukan" jika tidak ada baris yang cocok
            if (!hasMatch && tableRows.length > 0) {
                noMatchMessage.classList.remove('d-none');
                tableHeader.style.display = 'none'; // Sembunyikan header tabel biar lebih rapi
            } else {
                noMatchMessage.classList.add('d-none');
                tableHeader.style.display = ''; 
            }
        });
    }
});
</script>