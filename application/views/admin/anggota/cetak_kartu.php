<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu - <?= htmlspecialchars($siswa['nama'] ?? 'Anggota') ?></title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #e2e8f0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        
        /* Kita gunakan pixel (px) agar strukturnya kebal dan stabil */
        .id-card { 
            width: 320px; 
            height: 204px; 
            background: #ffffff; 
            border-radius: 8px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.15); 
            overflow: hidden; 
            position: relative; 
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
        }

        .card-header { 
            background: linear-gradient(135deg, #00b964 0%, #009e55 100%); 
            color: white; 
            text-align: center; 
            padding: 8px 10px; 
        }
        .card-header h4 { margin: 0; font-size: 13px; font-weight: bold; letter-spacing: 1px; }
        .card-header p { margin: 2px 0 0; font-size: 9px; opacity: 0.9; }

        /* Flexbox super ketat agar foto dan teks sejajar ke samping */
        .card-body { 
            padding: 12px 15px; 
            display: flex; 
            flex-direction: row; 
            align-items: flex-start; 
            gap: 15px; 
        }

        /* Kotak Foto Dikunci */
        .photo-box { 
            width: 65px; 
            height: 85px; 
            background-color: #f8f9fa; 
            border: 2px solid #00b964; 
            border-radius: 6px; 
            overflow: hidden; 
            flex-shrink: 0; /* Mencegah foto mengecil atau membesar sendiri */
        }
        .photo-box img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }

        /* Kotak Detail Siswa */
        .details { 
            flex-grow: 1; 
            overflow: hidden;
        }
        .title { 
            font-weight: bold; 
            font-size: 14px; 
            color: #00b964; 
            margin: 0 0 6px 0; 
            border-bottom: 2px solid #e8f8f1; 
            padding-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: capitalize;
        }
        .details table { width: 100%; border-collapse: collapse; font-size: 11px; color: #2d3436; }
        .details td { padding: 3px 0; vertical-align: top; }

        /* Area Barcode Bawah */
        .card-footer { 
            position: absolute; 
            bottom: 0; 
            width: 100%; 
            background: #f8f9fa; 
            text-align: center; 
            padding: 6px 0; 
            border-top: 1px dashed #cbd5e1; 
        }
        .barcode-text { font-family: 'Courier New', monospace; font-size: 12px; letter-spacing: 4px; font-weight: bold; color: #333; }

        /* Pengaturan Khusus Saat Kertas Di-Print */
        @media print {
            body { background: white; padding: 0; align-items: flex-start; justify-content: flex-start; }
            .id-card { box-shadow: none; border: 1px solid #000; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="id-card">
        <div class="card-header">
            <h4>KARTU PERPUSTAKAAN</h4>
            <p>SMK YAJ DEPOK</p>
        </div>
        
        <div class="card-body">
            <div class="photo-box">
                <?php $foto_profil = !empty($siswa['foto']) ? $siswa['foto'] : 'default_profil.png'; ?>
                <img src="<?= base_url('uploads/profil/' . $foto_profil) ?>" alt="Foto">
            </div>
            
            <div class="details">
                <h5 class="title"><?= htmlspecialchars($siswa['nama'] ?? '-') ?></h5>
                <table>
                    <tr>
                        <td width="30%"><strong>NIS</strong></td>
                        <td width="5%">:</td>
                        <td width="65%"><strong><?= htmlspecialchars($siswa['nis'] ?? '-') ?></strong></td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['kelas'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Telepon</strong></td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['telepon'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <div class="barcode-text">* <?= htmlspecialchars($siswa['nis'] ?? '000000') ?> *</div>
        </div>
    </div>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>