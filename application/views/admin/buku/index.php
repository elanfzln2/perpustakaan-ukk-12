<style>
    /* CONTAINER */
    .dashboard-container {
        margin-left: -20px;
        padding: 20px 30px; 
        min-height: 50vh;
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
    .table-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden; 
    }

    /* BUTTON */
    .btn-tambah {
        background: #00b964;
        color: white;
        border-radius: 10px;
        padding: 12px 18px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        border: none;
    }

    .btn-tambah:hover {
        background: #009e55;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,185,100,0.3);
        color: white;
    }

    /* Styling Search/Filter Input */
    .search-box .form-control {
        border-radius: 8px;
        border: 1px solid #e5e7eb;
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
        color: #94a3b8;
        z-index: 4;
    }

    /* TABLE */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .table td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }
    
    .table tbody tr:last-child td { 
        border-bottom: none; 
    }

    /* BADGE */
    .badge-kode {
        background: #00b964;
        padding: 6px 10px;
        font-size: 12px;
    }

    .badge-stok {
        background: #00cba9;
        padding: 6px 10px;
        font-size: 12px;
    }

    /* BUTTON AKSI */
    .btn-edit {
        background: #f59e0b;
        color: white;
        border-radius: 6px;
        padding: 6px 10px;
        transition: 0.2s;
    }
    .btn-edit:hover { background: #d97706; color: white; }

    .btn-hapus {
        background: #ef4444;
        color: white;
        border-radius: 6px;
        padding: 6px 10px;
        transition: 0.2s;
    }
    .btn-hapus:hover { background: #dc2626; color: white; }

</style>

<div class="dashboard-container">

    <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="bi bi-book me-2 text-success"></i>Kelola Data Buku</h2>
            <p>Manajemen data buku perpustakaan</p>
        </div>

        <a href="<?= base_url('buku/tambah') ?>" class="btn btn-tambah mt-3 mt-md-0">
            <i class="bi bi-plus-circle me-2"></i>Tambah Buku
        </a>
    </div>

    <div class="mb-4" style="max-width: 300px;">
        <div class="search-box position-relative">
            <i class="bi bi-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control bg-white" placeholder="Cari buku...">
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" style="border-radius: 12px;">
            <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" style="border-radius: 12px;">
            <i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle" id="bukuTable">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Cover</th> <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (empty($buku)): ?>
                    <tr id="emptyRow">
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox" style="font-size: 40px;"></i>
                            <p class="mt-2 mb-0">Belum ada data koleksi buku.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($buku as $b): ?>
                    <tr class="data-row">
                        <td class="ps-4 text-muted"><?= $no++ ?></td>
                        
                        <td>
                            <div style="width: 45px; height: 60px; border-radius: 6px; overflow: hidden; border: 1px solid #eaeaea;">
                                <?php $foto = (!empty($b['gambar'])) ? $b['gambar'] : 'default.jpg'; ?>
                                <img src="<?= base_url('uploads/buku/' . $foto) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </td>

                        <td>
                            <span class="badge badge-kode">
                                <?= htmlspecialchars($b['kode_buku']) ?>
                            </span>
                        </td>

                        <td class="fw-semibold text-dark">
                            <?= htmlspecialchars($b['judul']) ?>
                        </td>

                        <td class="text-muted">
                            <?= htmlspecialchars($b['pengarang']) ?>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                <?= htmlspecialchars($b['kategori'] ?: 'Umum') ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <?php if ($b['stok'] > 0): ?>
                                <span class="badge badge-stok"><?= $b['stok'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?= base_url('buku/edit/'.$b['id']) ?>" class="btn btn-sm btn-edit" title="Edit Buku">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= base_url('buku/hapus/'.$b['id']) ?>" class="btn btn-sm btn-hapus" title="Hapus Buku"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>

            <div id="noMatchMessage" class="text-center py-5 d-none">
                <i class="bi bi-search text-muted opacity-25" style="font-size: 48px;"></i>
                <p class="text-muted mt-3 mb-0">Buku yang kamu cari tidak ditemukan.</p>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.data-row');
    const noMatchMessage = document.getElementById('noMatchMessage');
    const tableHeader = document.querySelector('#bukuTable thead');

    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            let filterValue = this.value.toLowerCase();
            let hasMatch = false;

            tableRows.forEach(function(row) {
                // Mengambil seluruh teks di dalam baris
                let rowText = row.textContent.toLowerCase();
                
                if (rowText.indexOf(filterValue) > -1) {
                    row.style.display = '';
                    hasMatch = true;
                } else {
                    row.style.display = 'none';
                }
            });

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