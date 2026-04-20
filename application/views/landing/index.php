<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Navbar Styling */
        .navbar { background: linear-gradient(135deg, #00b964, #009e55); padding: 15px 0; box-shadow: 0 4px 15px rgba(0, 185, 100, 0.2); }
        .navbar-brand { color: white !important; font-weight: 700; font-size: 24px; }
        .btn-login { background-color: white; color: #00b964; font-weight: 600; border-radius: 50px; padding: 8px 25px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-login:hover { background-color: #f1f2f6; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

        /* Hero Section */
        .hero-section { text-align: center; padding: 60px 20px; background-color: white; border-bottom: 1px solid #eaeaea; }
        .hero-section h1 { font-weight: 800; color: #2d3436; margin-bottom: 15px; }
        .hero-section p { color: #636e72; font-size: 18px; max-width: 600px; margin: 0 auto; }

        /* Card Buku (Sama dengan desain siswa sebelumnya) */
        .library-card { background: white; border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.04); transition: 0.3s; height: 100%; display: flex; flex-direction: column; overflow: hidden; }
        .library-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0, 185, 100, 0.15); }
        .card-cover-wrapper { height: 220px; background-color: #f1f2f6; position: relative; }
        .card-cover-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        
        /* Tombol Pinjam Terkunci */
        .btn-locked { background-color: #e8f8f1; color: #00b964; font-weight: 600; border-radius: 50px; padding: 8px 20px; text-decoration: none; transition: 0.3s; border: 1px solid #00b964; text-align: center; display: block; }
        .btn-locked:hover { background-color: #00b964; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-book-half me-2"></i>Perpustakaan Digital</a>
            <div class="ms-auto">
                <a href="<?= base_url('auth') ?>" class="btn-login"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk / Daftar</a>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <h1>Temukan Buku Favoritmu!</h1>
        <p>Jelajahi koleksi buku terbaru dari perpustakaan kami. Masuk atau buat akun untuk mulai meminjam buku secara digital.</p>
    </div>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold"><i class="bi bi-stars text-warning me-2"></i>Koleksi Terbaru</h4>
        </div>

        <div class="row g-4">
            <?php foreach ($buku as $b): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="library-card">
                    <div class="card-cover-wrapper">
                        <?php $foto_buku = (!empty($b['gambar'])) ? $b['gambar'] : 'default.jpg'; ?>
                        <img src="<?= base_url('uploads/buku/' . $foto_buku) ?>" alt="Cover Buku">
                        <?php if ($b['kategori']): ?>
                            <span class="badge bg-light text-success position-absolute top-0 end-0 m-2 shadow-sm"><?= htmlspecialchars($b['kategori']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body d-flex flex-column p-3">
                        <small class="text-muted fw-bold mb-1"><i class="bi bi-upc-scan me-1"></i><?= $b['kode_buku'] ?></small>
                        <h6 class="fw-bold text-dark mb-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($b['judul']) ?></h6>
                        <p class="text-muted small mb-3">Oleh: <?= htmlspecialchars($b['pengarang']) ?></p>
                        
                        <div class="mt-auto pt-2 border-top">
                            <a href="<?= base_url('auth') ?>" class="btn-locked" onclick="alert('Silakan Login atau Daftar Akun terlebih dahulu untuk meminjam buku ini ya!')">
                                <i class="bi bi-lock-fill me-1"></i> Pinjam Buku
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <p class="text-muted">Ingin melihat lebih banyak koleksi?</p>
            <a href="<?= base_url('auth') ?>" class="btn btn-outline-success rounded-pill px-4 fw-bold">Daftar Sekarang Jadi Anggota</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>