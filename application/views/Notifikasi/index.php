<style>
    .notif-container { max-width: 800px; margin: 0 auto; padding: 20px 0; }
    .notif-card { background: #fff; border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 15px; overflow: hidden; transition: 0.2s; }
    .notif-card:hover { transform: translateX(5px); box-shadow: 0 4px 15px rgba(0,185,100,0.1); }
    .notif-unread { background-color: #f0fdf4; border-left: 4px solid #00b964; }
    .notif-read { border-left: 4px solid transparent; }
    
    .icon-box { width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; flex-shrink: 0; }
    
    /* Warna Ikon Berdasarkan Jenis Notif */
    .bg-pinjam { background: #e0f2fe; color: #0ea5e9; }
    .bg-kembali { background: #dcfce7; color: #10b981; }
    .bg-denda { background: #fee2e2; color: #ef4444; }
    .bg-jatuh_tempo { background: #fef3c7; color: #f59e0b; }
    .bg-sistem { background: #f3f4f6; color: #6b7280; }
</style>

<div class="notif-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-bell-fill text-success me-2"></i>Pusat Notifikasi</h3>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <?php if (empty($notifikasi)): ?>
        <div class="text-center py-5">
            <i class="bi bi-bell-slash text-muted opacity-25" style="font-size: 60px;"></i>
            <h5 class="text-muted mt-3">Belum ada notifikasi</h5>
            <p class="text-muted small">Semua aktivitas dan pemberitahuan akan muncul di sini.</p>
        </div>
    <?php else: ?>
        
        <div class="notif-list">
            <?php foreach ($notifikasi as $n): ?>
                
                <?php 
                    // Tentukan ikon berdasarkan jenis
                    $icon = 'bi-info-circle';
                    $bg_class = 'bg-sistem';
                    if ($n['jenis'] == 'pinjam') { $icon = 'bi-book'; $bg_class = 'bg-pinjam'; }
                    if ($n['jenis'] == 'kembali') { $icon = 'bi-check-circle'; $bg_class = 'bg-kembali'; }
                    if ($n['jenis'] == 'denda') { $icon = 'bi-exclamation-triangle'; $bg_class = 'bg-denda'; }
                    if ($n['jenis'] == 'jatuh_tempo') { $icon = 'bi-clock-history'; $bg_class = 'bg-jatuh_tempo'; }
                    
                    // Status belum dibaca (Highlight hijau)
                    $card_status = ($n['is_read'] == 0) ? 'notif-unread' : 'notif-read';
                ?>

                <div class="notif-card <?= $card_status ?> p-3 d-flex align-items-center gap-3">
                    <div class="icon-box <?= $bg_class ?>">
                        <i class="bi <?= $icon ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($n['judul']) ?></h6>
                            <small class="text-muted" style="font-size: 11px;">
                                <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
                            </small>
                        </div>
                        <p class="mb-0 text-muted" style="font-size: 12px; line-height: 1.4;"><?= $n['pesan'] ?></p>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
        
    <?php endif; ?>
</div>