<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Perpustakaan</title>
    <style>
        /* Pengaturan Dasar Kertas & Font Formal */
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.5; padding: 20px; }
        
        /* Kop Surat */
        .kop-surat { text-align: center; margin-bottom: 20px; }
        .kop-surat h1 { margin: 0; font-size: 18pt; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .kop-surat h2 { margin: 0; font-size: 14pt; text-transform: uppercase; font-weight: bold; }
        .kop-surat p { margin: 5px 0 0; font-size: 11pt; }
        
        /* Garis Ganda Kop Surat */
        .garis-kop { border: 0; border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; margin-top: 15px; margin-bottom: 25px; }

        /* Meta / Info Surat (Nomor, Hal, Tanggal) */
        .info-surat { width: 100%; margin-bottom: 20px; font-size: 12pt; border: none; }
        .info-surat td { border: none; padding: 3px; vertical-align: top; }

        /* Tabel Laporan Utama */
        .table-laporan { width: 100%; border-collapse: collapse; margin-bottom: 40px; font-size: 11pt; }
        .table-laporan th, .table-laporan td { border: 1px solid #000; padding: 8px 10px; }
        .table-laporan th { background-color: #e2e8f0; text-align: center; font-weight: bold; text-transform: uppercase; font-size: 10pt;}
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Area Tanda Tangan */
        .ttd-area { width: 100%; margin-top: 30px; border: none; page-break-inside: avoid; }
        .ttd-area td { border: none; text-align: center; width: 50%; vertical-align: bottom; }
        .nama-ttd { font-weight: bold; text-decoration: underline; margin-bottom: 0; }
        .nip-ttd { margin-top: 2px; }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h1>PERPUSTAKAAN DIGITAL PROGRAM KEAHLIAN PPLG</h1>
        <h2>SMK YAJ Cilodong</h2>
        <p>Jl. Ahmad Yani No. 123, Kota Bogor, Prov. Jawa Barat 16161<br>
        Telp: (0251) 1234567 | Email: perpus_pplg@smk.hebat.sch.id</p>
        <hr class="garis-kop">
    </div>

    <!-- METADATA SURAT LAPORAN -->
    <table class="info-surat">
        <tr>
            <td width="15%">Nomor</td>
            <td width="2%">:</td>
            <td width="43%">024/PERPUS-PPLG/<?= date('m/Y') ?></td>
            <td width="40%" class="text-right">Bogor, <?= date('d F Y') ?></td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td><strong>Laporan Transaksi Peminjaman Buku</strong></td>
            <td></td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>:</td>
            <td><?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?></td>
            <td></td>
        </tr>
        <tr>
            <td>Status Filter</td>
            <td>:</td>
            <td><?= ucfirst($status) ?></td>
            <td></td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="table-laporan">
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="20%">Nama Peminjam (NIS)</th>
                <th width="25%">Judul Buku (Kode)</th>
                <th width="15%">Tanggal Pinjam</th>
                <th width="15%">Batas Kembali</th>
                <th width="10%">Status</th>
                <th width="10%" class="text-right">Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr><td colspan="7" class="text-center" style="padding: 20px;">Tidak ada data transaksi pada periode ini.</td></tr>
            <?php else: ?>
                <?php $no = 1; $total = 0; foreach ($laporan as $l): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong><?= $l['nama'] ?></strong><br><small><?= $l['nis'] ?></small></td>
                    <td><strong><?= $l['judul'] ?></strong><br><small><?= $l['kode_buku'] ?></small></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($l['tanggal_pinjam'])) ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($l['tanggal_kembali'])) ?></td>
                    <td class="text-center"><?= ucfirst($l['status']) ?></td>
                    <td class="text-right">
                        <?php 
                            $denda = $l['status'] == 'dikembalikan' ? $l['denda'] : 0;
                            $total += $denda;
                            echo $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : '-';
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <th colspan="6" class="text-right">TOTAL PENDAPATAN DENDA</th>
                    <th class="text-right">Rp <?= number_format($total, 0, ',', '.') ?></th>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- AREA TANDA TANGAN -->
    <table class="ttd-area">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Perpustakaan
                <br><br><br><br><br>
                <p class="nama-ttd">Arief Fadilah ST.</p>
                <p class="nip-ttd">NIP. 19800101 200501 1 001</p>
            </td>
            <td>
                <br>
                Sekretaris Perpustakaan
                <br><br><br><br><br>
                <p class="nama-ttd">Fazlan Muzaki</p>
                <p class="nip-ttd">NIS. 10203040</p>
            </td>
        </tr>
    </table>

    <!-- Script agar otomatis membuka dialog print saat halaman dimuat -->
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>