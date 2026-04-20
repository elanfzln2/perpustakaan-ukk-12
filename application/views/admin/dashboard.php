<style>
    
    /* Styling khusus konten Dashboard */
    .stat-box { background-color: #ffffff; border-radius: 12px; padding: 20px 15px; text-align: center; border: 1px solid #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: transform 0.3s ease, border-color 0.3s ease; }
    .stat-box:hover { border-color: #00b964; transform: translateY(-3px); }
    .action-panel { background-color: #ffffff; border-radius: 12px; padding: 20px; border: 1px solid #eaeaea; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    .action-panel-header { background-color: #00b964; color: white; padding: 10px 15px; border-radius: 8px; text-align: center; font-weight: bold; font-size: 16px; margin-bottom: 15px; }
    
    /* Notifikasi & Header */
    .notif-bell { color: #64748b; font-size: 1.4rem; transition: transform 0.3s ease, color 0.3s ease; display: flex; align-items: center; text-decoration: none; }
    .notif-bell:hover { color: #00b964; transform: scale(1.1) rotate(10deg); }
    .notif-badge { font-size: 0.65rem; padding: 4px 6px; border: 2px solid #f4f5f7; }

    /* Aksi Cepat Melebar */
    .quick-action-wrapper { display: flex; gap: 15px; overflow-x: auto; padding-bottom: 10px; }
    .quick-action-wrapper::-webkit-scrollbar { height: 6px; }
    .quick-action-wrapper::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    .btn-action-custom { min-width: 220px; background-color: #00cba9; color: white; border: none; border-radius: 8px; padding: 12px 20px; font-weight: 600; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; white-space: nowrap; }
    .btn-action-custom:hover { background-color: #00a88d; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 203, 169, 0.3); }
    .btn-action-dark { background-color: #2d3436; }
    .btn-action-dark:hover { background-color: #1e2527; box-shadow: 0 5px 15px rgba(45, 52, 54, 0.3); }

    /* Chart Card */
    .chart-card { background: #fff; border-radius: 12px; border: 1px solid #eaeaea; padding: 20px; height: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    .chart-title { font-size: 14px; font-weight: bold; color: #2d3436; margin-bottom: 15px; display: flex; align-items: center; }

/* =======================================================
       PERBAIKAN KHUSUS LAYAR HP (MOBILE FIXES)
       ======================================================= */
    @media (max-width: 768px) {
        /* 1. Mengatur ulang Header agar lebih proporsional */
        .page-header {
            display: block !important; /* Mematikan flex sejajar */
            margin-top: 5px;
        }
        
        /* 2. Judul diberi jarak kanan agar tidak tertutup tombol menu garis tiga */
        .page-header > div:first-child {
            margin-bottom: 20px;
            padding-right: 50px; 
        }

        /* 3. Lonceng & Tanggal dibungkus kotak putih agar terlihat seperti menu khusus */
        .page-header > div:last-child {
            display: flex !important;
            width: 100%;
            justify-content: space-between !important; /* Lonceng di kiri, tanggal di kanan */
            align-items: center !important;
            background-color: #ffffff;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #eaeaea;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-top: 0 !important;
        }

        /* 4. Merapikan jarak antar kotak statistik */
        .stat-box {
            margin-bottom: 5px;
        }
        
        /* 5. Memperhalus scroll di aksi cepat khusus untuk layar sentuh */
        .quick-action-wrapper {
            padding-bottom: 15px;
            -webkit-overflow-scrolling: touch;
        }

        /* 6. Mengecilkan font judul tabel/chart agar tidak terpotong */
        .chart-title, .action-panel-header span {
            font-size: 13px !important;
        }
    }
</style>

<div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4 pt-1">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2 me-2" style="color: #00b964;"></i>Dashboard Admin</h2>
        <p class="text-muted mb-0" style="font-size: 14px;">Selamat datang di panel administrasi perpustakaan</p>
    </div>
    
    <div class="d-flex align-items-center gap-4 mt-3 mt-md-0">
        <div class="dropdown">
            <a href="#" class="position-relative notif-bell text-decoration-none" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Lihat Notifikasi">
                <i class="bi bi-bell-fill fs-4" style="color: #64748b;"></i>
                <?php if(isset($unread_notif) && $unread_notif > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge">
                        <?= $unread_notif > 99 ? '99+' : $unread_notif ?>
                    </span>
                <?php endif; ?>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-3" aria-labelledby="notifDropdown" style="width: 320px; border-radius: 12px; margin-top: 15px;">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <span class="fw-bold text-dark fs-6">Notifikasi Terbaru</span>
                    <?php if(isset($unread_notif) && $unread_notif > 0): ?>
                        <span class="badge bg-success rounded-pill"><?= $unread_notif ?> Baru</span>
                    <?php endif; ?>
                </div>
                
                <div style="max-height: 280px; overflow-y: auto; overflow-x: hidden;">
                    <?php if(empty($list_notif)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-bell-slash text-muted opacity-25 fs-1"></i>
                            <p class="text-muted small mt-2 mb-0">Belum ada notifikasi.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($list_notif as $n): ?>
                            <li>
                                <a class="dropdown-item p-2 rounded text-wrap" href="#">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 13px;"><?= htmlspecialchars($n['judul']) ?></h6>
                                        <small class="text-muted" style="font-size: 10px;"><?= date('H:i', strtotime($n['created_at'])) ?></small>
                                    </div>
                                    <p class="mb-0 text-muted" style="font-size: 12px; line-height: 1.4;"><?= $n['pesan'] ?></p>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="text-center pt-2">
                    <a href="<?= base_url('notifikasi') ?>" class="text-success text-decoration-none small fw-bold">Lihat Semua di Pusat Notifikasi</a>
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
            <i class="bi bi-book fs-2 mb-2" style="color: #667eea;"></i>
            <h3 class="fw-bold mb-0 text-dark"><?= $total_buku ?></h3>
            <h6 class="text-muted fw-bold mb-0 mt-1" style="font-size: 13px;">Total Buku</h6>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-box h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-people fs-2 mb-2" style="color: #00b964;"></i>
            <h3 class="fw-bold mb-0 text-dark"><?= $total_anggota ?></h3>
            <h6 class="text-muted fw-bold mb-0 mt-1" style="font-size: 13px;">Total Anggota</h6>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-box h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-arrow-left-right fs-2 mb-2" style="color: #e17055;"></i>
            <h3 class="fw-bold mb-0 text-dark"><?= $total_peminjaman ?></h3>
            <h6 class="text-muted fw-bold mb-0 mt-1" style="font-size: 13px;">Peminjaman Aktif</h6>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="action-panel">
            <div class="action-panel-header mb-3" style="text-align: left; background: transparent; color: #2d3436; padding: 0;">
                <i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Aksi Cepat
            </div>
            <div class="quick-action-wrapper">
                <a href="<?= base_url('buku/tambah') ?>" class="btn-action-custom">
                    <i class="bi bi-plus-circle fs-5 me-2"></i> Tambah Buku Baru
                </a>
                <a href="<?= base_url('anggota/tambah') ?>" class="btn-action-custom">
                    <i class="bi bi-person-plus fs-5 me-2"></i> Tambah Anggota
                </a>
                <a href="<?= base_url('transaksi/tambah') ?>" class="btn-action-custom">
                    <i class="bi bi-arrow-left-right fs-5 me-2"></i> Transaksi Baru
                </a>
                <a href="<?= base_url('transaksi') ?>" class="btn-action-custom btn-action-dark">
                    <i class="bi bi-list-check fs-5 me-2"></i> Semua Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title"><i class="bi bi-activity text-primary me-2"></i>Statistik Transaksi</div>
            <div id="chartTransaksi"></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title"><i class="bi bi-pie-chart-fill text-success me-2"></i>Distribusi Kategori</div>
            <div id="chartBuku" class="d-flex justify-content-center align-items-center" style="min-height: 250px;"></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title"><i class="bi bi-person-check-fill text-warning me-2"></i>Aktivitas Anggota</div>
            <div id="chartAnggota" class="d-flex justify-content-center align-items-center" style="min-height: 250px;"></div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <div class="action-panel p-0 overflow-hidden">
            <div class="action-panel-header mx-4 mt-4 mb-0 d-flex justify-content-between align-items-center" style="background-color: transparent; color: #2d3436; border-bottom: 2px solid #eaeaea; border-radius: 0; padding-left: 0; padding-right: 0;">
                <span class="fw-bold"><i class="bi bi-clock-history me-2" style="color: #00b964;"></i>Transaksi Terbaru</span>
                <a href="<?= base_url('transaksi') ?>" class="btn btn-sm" style="background-color: #e8f8f1; color: #00b964; border-radius: 6px; font-weight: bold;">Lihat Semua</a>
            </div>
            
            <div class="p-4 pt-3">
                <?php if (empty($peminjaman_terbaru)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted opacity-25" style="font-size: 48px;"></i>
                        <p class="text-muted mt-3 mb-0">Belum ada transaksi terbaru.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-3">Nama Anggota</th>
                                    <th class="py-3">Judul Buku</th>
                                    <th class="py-3">Tanggal Pinjam</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($peminjaman_terbaru as $p): ?>
                                <tr>
                                    <td class="ps-3 py-3 fw-bold text-dark"><?= htmlspecialchars($p['nama']) ?></td>
                                    <td class="py-3 text-muted"><?= htmlspecialchars($p['judul']) ?></td>
                                    <td class="py-3"><?= date('d M Y', strtotime($p['tanggal_pinjam'])) ?></td>
                                    <td class="py-3">
                                        <?php if ($p['status'] == 'pending'): ?>
                                            <span class="badge bg-info text-white px-2 py-1" style="border-radius: 6px;">
                                                <i class="bi bi-hourglass-split me-1" style="font-size: 10px;"></i>Proses
                                            </span>
                                        <?php elseif ($p['status'] == 'dipinjam'): ?>
                                            <span class="badge bg-warning text-dark px-2 py-1" style="border-radius: 6px;">Dipinjam</span>
                                        <?php elseif ($p['status'] == 'dikembalikan'): ?>
                                            <span class="badge bg-success text-white px-2 py-1" style="border-radius: 6px;">Dikembalikan</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary text-white px-2 py-1" style="border-radius: 6px;"><?= ucfirst($p['status']) ?></span>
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

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
window.onload = function() {

    if (typeof ApexCharts === "undefined") {
        console.error("ApexCharts gagal dimuat!");
        return;
    }

    const dataTrans = <?= !empty($grafik_data) ? $grafik_data : '[]' ?>;
    const labelTrans = <?= !empty($grafik_label) ? $grafik_label : '[]' ?>;
    const dataBukuRaw = <?= !empty($grafik_buku_data) ? $grafik_buku_data : '[]' ?>;
    const labelBukuRaw = <?= !empty($grafik_buku_label) ? $grafik_buku_label : '[]' ?>;

    // 1. CHART TRANSAKSI (Area Modern)
    if (document.querySelector("#chartTransaksi")) {
        new ApexCharts(document.querySelector("#chartTransaksi"), {
            series: [{
                name: 'Transaksi',
                data: dataTrans.length ? dataTrans : [0,0,0,0,0,0]
            }],
            chart: { type: 'area', height: 260, toolbar: { show: false }, zoom: { enabled: false } },
            colors: ['#00cba9'],
            fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1 } },
            stroke: { curve: 'smooth', width: 3 },
            grid: { borderColor: '#e5e7eb', strokeDashArray: 4 },
            xaxis: { categories: labelTrans.length ? labelTrans : ["-","-","-","-","-","-"], labels: { style: { colors: '#6b7280' } } },
            yaxis: { labels: { style: { colors: '#6b7280' } } }
        }).render();
    }

    // 2. CHART BUKU (Donut Seperti Desain Awal)
    if (document.querySelector("#chartBuku")) {
        let finalDataBuku = dataBukuRaw.map(num => Number(num));
        let finalLabelBuku = labelBukuRaw;

        if (finalDataBuku.length === 0) {
            finalDataBuku = [1];
            finalLabelBuku = ["Belum Ada Data"];
        }

        new ApexCharts(document.querySelector("#chartBuku"), {
            series: finalDataBuku,
            labels: finalLabelBuku,
            chart: { type: 'donut', height: 270 },
            colors: ['#8b5cf6', '#0ea5e9', '#f59e0b', '#ec4899', '#10b981', '#f43f5e', '#6366f1', '#14b8a6', '#f97316', '#eab308'],
            stroke: { show: true, colors: ['#fff'], width: 3 },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '14px', color: '#9ca3af' },
                            value: { show: true, fontSize: '28px', fontWeight: 700, color: '#2d3436' },
                            total: {
                                show: true, showAlways: true, label: 'TOTAL', fontSize: '14px',
                                formatter: function (w) {
                                    if (w.globals.labels[0] === "Belum Ada Data") return 0;
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            legend: { position: 'bottom', markers: { radius: 12 } }
        }).render();
    }

    // 3. CHART ANGGOTA (Radial Putus-Putus)
    if (document.querySelector("#chartAnggota")) {
        new ApexCharts(document.querySelector("#chartAnggota"), {
            series: [75],
            chart: { type: 'radialBar', height: 300 },
            colors: ['#f59e0b'],
            plotOptions: {
                radialBar: {
                    startAngle: -135, endAngle: 135,
                    hollow: { size: '65%', background: 'transparent' },
                    track: { background: '#f1f5f9', strokeWidth: '100%', margin: 0 },
                    dataLabels: {
                        name: { show: true, color: '#a0aec0', fontSize: '13px', offsetY: -10 },
                        value: { show: true, fontSize: '36px', fontWeight: 700, color: '#f59e0b', offsetY: 10, formatter: function(val) { return val + "%"; } }
                    }
                }
            },
            stroke: { dashArray: 5, lineCap: 'round' },
            labels: ['ANGGOTA AKTIF']
        }).render();
    }
};
</script>