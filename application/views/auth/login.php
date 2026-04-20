<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>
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
        }

        .login-wrapper {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.1);
            display: flex;
            overflow: hidden;
            width: 850px;
            max-width: 100%;
            min-height: 480px;
        }

        /* Bagian Kiri (Form Login) */
        .form-container {
            width: 50%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            animation: slideInLeft 0.6s ease-out forwards; /* Efek Animasi Kiri */
        }

        .form-container h1 {
            font-weight: bold;
            margin-bottom: 25px;
            color: #000;
        }

        .form-container p.subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .form-group {
            width: 100%;
            margin-bottom: 15px;
        }

        .form-group input {
            background-color: #f0f0f0;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 5px;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .forgot-password {
            color: #555;
            font-size: 14px;
            text-decoration: none;
            margin: 15px 0 25px;
            display: inline-block;
        }

        .btn-signin {
            border-radius: 30px;
            border: none;
            background-color: #00cba9; /* Warna hijau tosca seperti di gambar */
            color: #FFFFFF;
            font-size: 13px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.1s ease-in;
        }

        .btn-signin:active {
            transform: scale(0.95);
        }

        /* Bagian Kanan (Panel Hijau) */
        .panel-container {
            width: 50%;
            background-color: #00b964; /* Warna hijau rumput seperti di gambar */
            color: #ffffff;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            animation: slideInRight 0.6s ease-out forwards; /* Efek Animasi Kanan */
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

        .btn-signup {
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

        .btn-signup:hover {
            background-color: #ffffff;
            color: #00b964;
        }

        /* Styling Notifikasi & Error CodeIgniter */
        .alert {
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .validation-error { font-size: 12px; color: #e74c3c; margin-top: 5px; text-align: left; display: block;}

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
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
                width: 90%;
            }
            .form-container, .panel-container {
                width: 100%;
            }
            .panel-container {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>



    <div class="login-wrapper">
        
        <!-- Sisi Kiri (Form Sign In) -->
        <div class="form-container">
            <h1>Sign in</h1>

            <!-- Notifikasi Sukses/Error CodeIgniter -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="post">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username / NIS" value="<?= set_value('username') ?>" required>
                    <?= form_error('username', '<div class="validation-error">', '</div>') ?>
                </div>
                
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                    <?= form_error('password', '<div class="validation-error">', '</div>') ?>
                </div>

                <button type="submit" class="btn-signin">MASUK</button>
            </form>
        </div>

        

        <!-- Sisi Kanan (Panel Hijau) -->
        <div class="panel-container">
            <h1>Halo, Teman!</h1>
            <p>Daftarkan diri anda dan mulai gunakan<br>layanan kami segera</p>
            <!-- Tombol ini diarahkan ke halaman register CodeIgniter kamu -->
            <button class="btn-signup" onclick="window.location.href='<?= base_url('auth/register') ?>'">REGISTRASI</button>


            
<div style="margin-top: 25px; display: block;">
    <a href="<?= base_url() ?>" class="btn" style="background-color: transparent; color: white; border: 2px solid white; border-radius: 50px; padding: 12px 25px; font-weight: bold; font-size: 14px; transition: 0.3s;" onmouseover="this.style.backgroundColor='white'; this.style.color='#00b964'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='white'">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
</div>
        

    </div>

</body>
</html>