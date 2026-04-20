<style>
    .dashboard-container { margin-left: -30px; padding: 20px 30px; min-height: 100vh; background-color: #f4f5f7; }
    .card-filter { background: white; border-radius: 12px; border: 1px solid #eaeaea; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 24px; }
    .table-card { background: white; border-radius: 16px; border: 1px solid #eaeaea; box-shadow: 0 4px 6px rgba(0,0,0,0.02); overflow: hidden; }
    .btn-tampilkan { background-color: #00b964; color: white; border-radius: 8px; font-weight: 600; border: none; padding: 10px 20px; }
    .btn-tampilkan:hover { background-color: #009e55; color: white; }
    .btn-cetak { background-color: #2d3436; color: white; border-radius: 8px; font-weight: 600; border: none; padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center;}
    .btn-cetak:hover { background-color: #1e2527; color: white; }
</style>

<div class="dashboard-container">
    <div class="mb-4 pt-2">
        <h2 class="fw-bold mb-1"><i class="bi bi-file-earmark-bar-graph me-2" style="color: #00b964;"></i>Laporan Transaksi</h2>
        <p class="text-muted mb-0">Cetak dan pantau laporan peminjaman perpustakaan</p>
    </div>

    <!-- Kotak Filter (UBAH KE POST) -->
    <div class="card-filter">
        <form action="<?= base_url('laporan/index') ?>" method="POST" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">Dari Tanggal</label>
                <input type="date" class="form-control" name="tgl_awal" value="<?= $tgl_awal ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">Sampai Tanggal</label>
                <input type="date" class="form-control" name="tgl_akhir" value="<?= $tgl_akhir ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">Status Peminjaman</label>
                <select class="form-select" name="status">
                    <option value="semua" <?= $status == 'semua' ? 'selected' : '' ?>>Semua Status</option>
                    <option value="dipinjam" <?= $status == 'dipinjam' ? 'selected' : '' ?>>Sedang Dipinjam</option>
                    <option value="dikembalikan" <?= $status == 'dikembalikan' ? 'selected' : '' ?>>Telah Dikembalikan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-tampilkan flex-grow-1"><i class="bi bi-search me-2"></i>Tampilkan</button>
                
                <!-- LINK CETAK DIUBAH KE FORMAT GARIS MIRING (URI SEGMENT) -->
                <?php if (!empty($tgl_awal) && !empty($tgl_akhir)): ?>
                    <a href="<?= base_url('laporan/cetak/'.$tgl_awal.'/'.$tgl_akhir.'/'.$status) ?>" target="_blank" class="btn btn-cetak">
                        <i class="bi bi-printer me-2"></i>Cetak
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel Hasil Laporan -->
    <div class="table-card table-responsive">
        <table class="table table-hover mb-0" style="font-size: 14px;">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Peminjam</th>
                    <th class="py-3">Buku</th>
                    <th class="py-3">Tgl Pinjam</th>
                    <th class="py-3">Tgl Kembali</th>
                    <th class="py-3">Status</th>
                    <th class="pe-4 py-3 text-end">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tgl_awal)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar2-range fs-1 opacity-25 d-block mb-3"></i>
                            Silakan pilih rentang tanggal dan klik "Tampilkan" untuk melihat data.
                        </td>
                    </tr>
                <?php elseif (empty($laporan)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 opacity-50 d-block mb-2"></i>
                            Tidak ada data transaksi pada rentang tanggal ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; $total_denda = 0; foreach ($laporan as $l): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($l['nama']) ?></strong><br><small class="text-muted">NIS: <?= htmlspecialchars($l['nis']) ?></small></td>
                        <td><strong><?= htmlspecialchars($l['judul']) ?></strong><br><small class="text-muted">Kode: <?= htmlspecialchars($l['kode_buku']) ?></small></td>
                        <td><?= date('d/m/Y', strtotime($l['tanggal_pinjam'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($l['tanggal_kembali'])) ?></td>
                        <td>
                            <?php if ($l['status'] == 'dipinjam'): ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge bg-success">Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 text-end fw-bold">
                            <?php 
                                $denda = $l['status'] == 'dikembalikan' ? $l['denda'] : 0; 
                                $total_denda += $denda;
                                echo $denda > 0 ? '<span class="text-danger">Rp ' . number_format($denda, 0, ',', '.') . '</span>' : '<span class="text-muted">-</span>';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- Baris Total Denda -->
                    <tr class="table-light fw-bold" style="font-size: 15px;">
                        <td colspan="6" class="text-end py-3">Total Pendapatan Denda :</td>
                        <td class="pe-4 text-end text-danger py-3">Rp <?= number_format($total_denda, 0, ',', '.') ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>