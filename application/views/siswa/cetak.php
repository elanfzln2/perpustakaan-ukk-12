<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Riwayat Peminjaman - <?= htmlspecialchars($siswa['nama']) ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.5; padding: 20px; }
        .kop-surat { text-align: center; margin-bottom: 20px; }
        .kop-surat h1 { margin: 0; font-size: 18pt; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .kop-surat h2 { margin: 0; font-size: 14pt; text-transform: uppercase; font-weight: bold; }
        .kop-surat p { margin: 5px 0 0; font-size: 11pt; }
        .garis-kop { border: 0; border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin-top: 15px; margin-bottom: 25px; }
        
        .biodata { width: 100%; margin-bottom: 20px; font-size: 12pt; }
        .biodata td { padding: 4px; vertical-align: top; }
        
        .table-laporan { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 11pt; }
        .table-laporan th, .table-laporan td { border: 1px solid #000; padding: 8px 10px; }
        .table-laporan th { background-color: #e2e8f0; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .ttd-area { width: 100%; margin-top: 40px; }
        .ttd-area td { text-align: center; width: 50%; vertical-align: bottom; }
        .nama-ttd { font-weight: bold; text-decoration: underline; margin-bottom: 0; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>PERPUSTAKAAN DIGITAL PROGRAM KEAHLIAN PPLG</h1>
        <h2>SMK BINA ILMU KOTA BOGOR</h2>
        <p>Jl. Ahmad Yani No. 123, Kota Bogor, Prov. Jawa Barat 16161</p>
        <hr class="garis-kop">
    </div>

    <h3 class="text-center" style="text-decoration: underline; margin-bottom: 20px;">BUKTI RIWAYAT PEMINJAMAN BUKU</h3>

    <table class="biodata">
        <tr>
            <td width="20%">Nama Siswa</td>
            <td width="2%">:</td>
            <td width="78%"><strong><?= htmlspecialchars($siswa['nama']) ?></strong></td>
        </tr>
        <tr>
            <td>Nomor Induk (NIS)</td>
            <td>:</td>
            <td><?= htmlspecialchars($siswa['nis']) ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td><?= htmlspecialchars($siswa['kelas']) ?></td>
        </tr>
    </table>

    <table class="table-laporan">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Judul Buku</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="15%">Tgl Kembali</th>
                <th width="15%">Status</th>
                <th width="15%">Denda Dibayar</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $buku_belum_kembali = 0;
            foreach ($riwayat as $r): 
                if ($r['status'] == 'dipinjam') {
                    $buku_belum_kembali++;
                }
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['judul']) ?> <br><small>(<?= htmlspecialchars($r['kode_buku']) ?>)</small></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></td>
                <td class="text-center">
                    <?= $r['status'] == 'dipinjam' ? '<strong>BELUM KEMBALI</strong>' : 'Dikembalikan' ?>
                </td>
                <td class="text-right">
                    <?= ($r['status'] == 'dikembalikan' && $r['denda'] > 0) ? 'Rp ' . number_format($r['denda'], 0, ',', '.') : '-' ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="border: 1px dashed #000; padding: 15px; margin-bottom: 30px; background-color: #f8f9fa;">
        <strong>KETERANGAN:</strong><br>
        Berdasarkan data di atas, siswa yang bersangkutan dinyatakan:
        <?php if ($buku_belum_kembali > 0): ?>
            <h3 style="color: #c0392b; margin: 10px 0;">❌ MASIH MEMILIKI TANGGUNGAN <?= $buku_belum_kembali ?> BUKU</h3>
        <?php else: ?>
            <h3 style="color: #27ae60; margin: 10px 0;">✅ BEBAS TANGGUNGAN PERPUSTAKAAN</h3>
        <?php endif; ?>
    </div>

    <table class="ttd-area">
        <tr>
            <td>
                Siswa yang bersangkutan,
                <br><br><br><br><br>
                <p class="nama-ttd"><?= htmlspecialchars($siswa['nama']) ?></p>
                <p>NIS. <?= htmlspecialchars($siswa['nis']) ?></p>
            </td>
            <td>
                Bogor, <?= date('d F Y') ?><br>
                Petugas Perpustakaan,
                <br><br><br><br><br>
                <p class="nama-ttd">_______________________</p>
                <p>NIP. </p>
            </td>
        </tr>
    </table>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>