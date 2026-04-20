<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Perpustakaan Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f5f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-wrapper {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.1);
            display: flex;
            overflow: hidden;
            width: 900px; /* Diperlebar sedikit karena form register lebih banyak */
            max-width: 100%;
            min-height: 550px;
        }

        /* Bagian Kiri (Panel Hijau) */
        .panel-container {
            width: 45%;
            background-color: #00b964; /* Warna hijau rumput */
            color: #ffffff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            animation: slideInLeft 0.6s ease-out forwards; /* Efek Animasi Kiri */
        }

        .panel-container h1 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .panel-container p {
            font-size: 15px;
            font-weight: 300;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-signin-panel {
            border-radius: 30px;
            border: 1px solid #FFFFFF;
            background-color: transparent;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-signin-panel:hover {
            background-color: #ffffff;
            color: #00b964;
        }

        /* Bagian Kanan (Form Register) */
        .form-container {
            width: 55%;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            animation: slideInRight 0.6s ease-out forwards; /* Efek Animasi Kanan */
        }

        .form-container h1 {
            font-weight: bold;
            margin-bottom: 25px;
            color: #000;
        }

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .form-group {
            width: 100%;
            margin-bottom: 12px;
        }

        /* Group khusus untuk NIS dan Kelas agar sejajar kiri-kanan */
        .form-row-group {
            display: flex;
            gap: 15px;
            width: 100%;
        }
        
        .form-row-group .form-group {
            width: 50%;
        }

        .form-group input {
            background-color: #f0f0f0;
            border: none;
            padding: 12px 15px;
            width: 100%;
            border-radius: 5px;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
        }

        .btn-signup-form {
            border-radius: 30px;
            border: none;
            background-color: #00cba9; /* Warna hijau tosca */
            color: #FFFFFF;
            font-size: 13px;
            font-weight: bold;
            padding: 12px 45px;
            margin-top: 15px;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.1s ease-in;
            width: 100%;
        }

        .btn-signup-form:active {
            transform: scale(0.95);
        }

        /* Styling Notifikasi & Error CodeIgniter */
        .alert {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }
        .validation-error { 
            font-size: 11px; 
            color: #e74c3c; 
            margin-top: 4px; 
            text-align: left; 
            display: block;
        }

        /* Keyframes untuk Animasi */
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Responsif untuk layar HP */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }
            .panel-container, .form-container {
                width: 100%;
                padding: 40px 20px;
            }
            .form-row-group {
                flex-direction: column;
                gap: 0;
            }
            .form-row-group .form-group {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        
        <!-- Sisi Kiri (Panel Hijau) -->
        <div class="panel-container">
            <h1>Selamat Datang!</h1>
            <p>Sudah punya akun?<br>Silakan masuk dengan akun anda untuk mengakses layanan perpustakaan.</p>
            <button class="btn-signin-panel" onclick="window.location.href='<?= base_url('auth') ?>'">MASUK</button>

            <div style="margin-top: 10px; display: block;">
    <a href="<?= base_url() ?>" class="btn" style="background-color: transparent; color: white; border: 2px solid white; border-radius: 50px; padding: 12px 25px; font-weight: bold; font-size: 14px; transition: 0.3s;" onmouseover="this.style.backgroundColor='white'; this.style.color='#00b964'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='white'">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
</div>
        </div>

        <!-- Sisi Kanan (Form Register) -->
        <div class="form-container">
            <h1>Registrasi</h1>

            <!-- Notifikasi Error CodeIgniter -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-1"></i> <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/register') ?>" method="post">
                
                <!-- Row untuk NIS dan Kelas -->
                <div class="form-row-group">
                    <div class="form-group">
                        <input type="text" id="nis" name="nis" placeholder="NIS" value="<?= set_value('nis') ?>" required>
                        <?= form_error('nis', '<div class="validation-error">', '</div>') ?>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" id="kelas" name="kelas" placeholder="Kelas" value="<?= set_value('kelas') ?>" required>
                        <?= form_error('kelas', '<div class="validation-error">', '</div>') ?>
                    </div>
                </div>

                <div class="form-group">
                    <input type="text" id="nama" name="nama" placeholder="Nama Lengkap" value="<?= set_value('nama') ?>" required>
                    <?= form_error('nama', '<div class="validation-error">', '</div>') ?>
                </div>

                <div class="form-group">
                    <input type="text" id="alamat" name="alamat" placeholder="Alamat (Opsional)" value="<?= set_value('alamat') ?>">
                </div>

                <div class="form-group">
                    <input type="text" id="telepon" name="telepon" placeholder="No. Telepon (Opsional)" value="<?= set_value('telepon') ?>">
                </div>

                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Password (min 6 karakter)" required>
                    <?= form_error('password', '<div class="validation-error">', '</div>') ?>
                </div>

                <div class="form-group">
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Konfirmasi Password" required>
                    <?= form_error('password_confirm', '<div class="validation-error">', '</div>') ?>
                </div>
                
                <button type="submit" class="btn-signup-form">REGISTRASI</button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>