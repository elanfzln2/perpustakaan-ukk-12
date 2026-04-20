<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .stat-box { background-color: #ffffff; border-radius: 12px; padding: 20px 15px; text-align: center; border: 1px solid #eaeaea; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: transform 0.3s ease, border-color 0.3s ease; }
    .stat-box:hover { border-color: #00b964; transform: translateY(-3px); }
    .action-panel { background-color: #ffffff; border-radius: 12px; padding: 20px; border: 1px solid #eaeaea; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    .action-panel-header { background-color: #0f5c38; color: white; padding: 10px 15px; border-radius: 8px; text-align: center; font-weight: bold; font-size: 16px; margin-bottom: 15px; }
    .btn-action-custom { background-color: #00b964; color: white; border: none; border-radius: 8px; padding: 14px 15px; font-weight: 600; text-align: left; display: flex; align-items: center; text-decoration: none; transition: all 0.2s; }
    .btn-action-custom:hover { background-color: #00b964; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 203, 169, 0.3); }
    .btn-action-dark { background-color: #2d3436; }
    .btn-action-dark:hover { background-color: #1e2527; }
    .notif-bell { color: #64748b; font-size: 1.4rem; transition: transform 0.3s ease, color 0.3s ease; display: flex; align-items: center; text-decoration: none; }
    .notif-bell:hover { color: #00b964; transform: scale(1.1) rotate(10deg); }
    .notif-badge { font-size: 0.65rem; padding: 4px 6px; border: 2px solid #f4f5f7; }
</style>

<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4 pt-1">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-person-badge me-2" style="color: #00b964;"></i>Dashboard Siswa</h2>
        <p class="text-muted mb-0" style="font-size: 14px;">Selamat datang di area anggota perpustakaan</p>
    </div>
    
    <div class="d-flex align-items-center gap-4 mt-3 mt-md-0">
        <div class="dropdown">
            <a href="#" class="position-relative notif-bell text-decoration-none" id="notifDropdownSiswa" data-bs-toggle="dropdown" aria-expanded="false" title="Lihat Notifikasi">
                <i class="bi bi-bell-fill fs-4" style="color: #64748b;"></i>
                <?php if(isset($unread_notif) && $unread_notif > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge">
                        <?= $unread_notif > 99 ? '99+' : $unread_notif ?>
                    </span>
                <?php endif; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-3" aria-labelledby="notifDropdownSiswa" style="width: 320px; border-radius: 12px; margin-top: 15px;">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <span class="fw-bold text-dark fs-6">Pemberitahuan</span>
                    <?php if(isset($unread_notif) && $unread_notif > 0): ?>
                        <span class="badge bg-success rounded-pill"><?= $unread_notif ?> Baru</span>
                    <?php endif; ?>
                </div>
                
                <div style="max-height: 280px; overflow-y: auto; overflow-x: hidden;">
                    <?php if(empty($list_notif)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-bell-slash text-muted opacity-25 fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">Belum ada pemberitahuan untukmu.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($list_notif as $n): ?>
                            <li>
                                <a class="dropdown-item p-2 rounded text-wrap" href="#">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 13px;"><?= htmlspecialchars($n['judul']) ?></h6>
                                        <small class="text-muted" style="font-size: 10px;"><?= date('d M, H:i', strtotime($n['created_at'])) ?></small>
                                    </div>
                                    <p class="mb-0 text-muted" style="font-size: 12px; line-height: 1.4;"><?= htmlspecialchars($n['pesan']) ?></p>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="text-center pt-2">
                    <a href="<?= base_url('notifikasi') ?>" class="text-success text-decoration-none small fw-bold">Lihat Semua Pemberitahuan</a>
                </div>
            </ul>
        </div>

        <span class="badge shadow-sm" style="background-color: #ffffff; color: #00b964; padding: 10px 15px; font-size: 14px; border: 1px solid #00b964;">
            <i class="bi bi-calendar me-2"></i><?= date('d F Y') ?>
        </span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="stat-box h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-person-circle fs-2 mb-2" style="color: #00b964;"></i>
            <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($anggota['nama']) ?></h5>
            <span class="text-muted fw-medium" style="font-size: 13px;">NIS: <?= htmlspecialchars($anggota['nis']) ?> | Kelas: <?= htmlspecialchars($anggota['kelas']) ?></span>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-box h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-journal-bookmark fs-2 mb-2" style="color: #667eea;"></i>
            <h3 class="fw-bold mb-0 text-dark"><?= $total_pinjaman ?></h3>
            <h6 class="text-muted fw-bold mb-0 mt-1" style="font-size: 13px;">Total Peminjaman</h6>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-box h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-hourglass-split fs-2 mb-2" style="color: #e17055;"></i>
            <h3 class="fw-bold mb-0 text-dark"><?= $pinjaman_aktif ?></h3>
            <h6 class="text-muted fw-bold mb-0 mt-1" style="font-size: 13px;">Sedang Dipinjam</h6>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="action-panel h-100">
            <div class="action-panel-header">
                <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
            </div>
            <div class="d-flex flex-column gap-3 mt-3">
                <a href="<?= base_url('peminjaman') ?>" class="btn-action-custom">
                    <div style="background: rgba(255,255,255,0.2); border-radius: 6px; padding: 8px; margin-right: 12px;">
                        <i class="bi bi-book fs-5"></i>
                    </div> 
                    <span class="fs-6">Pinjam Buku Baru</span>
                </a>
                <a href="<?= base_url('peminjaman/riwayat') ?>" class="btn-action-custom btn-action-dark">
                    <div style="background: rgba(255,255,255,0.1); border-radius: 6px; padding: 8px; margin-right: 12px;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div> 
                    <span class="fs-6">Lihat Riwayat</span>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="action-panel h-100 p-0 overflow-hidden d-flex flex-column">
            <div class="action-panel-header mx-4 mt-4 mb-0 text-start" style="background-color: transparent; color: #2d3436; border: 1px solid #eaeaea;">
                <i class="bi bi-bar-chart-line-fill me-2" style="color: #00b964;"></i>Statistik Membaca (6 Bulan Terakhir)
            </div>
            <div class="p-4 pt-2 flex-grow-1" style="position: relative; height: 250px;">
                <canvas id="bacaChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="action-panel p-0 overflow-hidden">
            <div class="action-panel-header mx-4 mt-4 mb-0 d-flex justify-content-between align-items-center" style="background-color: transparent; color: #2d3436; border-bottom: 2px solid #eaeaea; border-radius: 0; padding-left: 0; padding-right: 0;">
                <span class="fw-bold"><i class="bi bi-list-ul me-2" style="color: #00b964;"></i>Riwayat Peminjaman Terbaru</span>
                <a href="<?= base_url('peminjaman/riwayat') ?>" class="btn btn-sm" style="background-color: #e8f8f1; color: #00b964; border-radius: 6px; font-weight: bold;">Lihat Semua</a>
            </div>
            
            <div class="p-4 pt-3">
                <?php if (empty($riwayat_terbaru)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted opacity-25" style="font-size: 48px;"></i>
                        <p class="text-muted mt-3 mb-0">Belum ada riwayat peminjaman</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-3">Tanggal Pinjam</th>
                                    <th class="py-3">Batas Kembali</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat_terbaru as $r): ?>
                                <tr>
                                    <td class="ps-3 py-3 fw-medium text-dark"><?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?></td>
                                    <td class="py-3 text-muted"><?= date('d M Y', strtotime($r['tanggal_kembali'])) ?></td>
                                    <td class="py-3">
                                        <?php if ($r['status'] == 'dipinjam'): ?>
                                            <?php if (strtotime($r['tanggal_kembali']) < strtotime(date('Y-m-d'))): ?>
                                                <span class="badge bg-danger px-2 py-1" style="border-radius: 6px;">Terlambat</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark px-2 py-1" style="border-radius: 6px;">Dipinjam</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-success px-2 py-1" style="border-radius: 6px;">Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('bacaChart').getContext('2d');
    
    // Membuat Gradient Warna Hijau untuk Grafik (Sesuai warna pastel / tema PPLG-mu)
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 185, 100, 0.5)');   
    gradient.addColorStop(1, 'rgba(0, 185, 100, 0.0)');

    const bacaChart = new Chart(ctx, {
        type: 'line',
        data: {
            // UBAH BAGIAN INI: Ambil data dari PHP
            labels: <?= $grafik_label ?>, 
            datasets: [{
                label: 'Jumlah Buku Dipinjam',
                // UBAH BAGIAN INI: Ambil data dari PHP
                data: <?= $grafik_data ?>, 
                
                backgroundColor: gradient,
                borderColor: '#00b964',
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#00b964',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false } // Menyembunyikan legend agar lebih bersih
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: '#eaeaea' },
                    ticks: { precision: 0, color: '#a0aec0' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#a0aec0' }
                }
            }
        }
    });
});
</script>