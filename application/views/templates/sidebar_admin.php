<div class="wrapper">

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <button class="btn mobile-toggle d-md-none" id="sidebarToggle">
        <i class="bi bi-list fs-4"></i>
    </button>

    <nav class="sidebar" id="mainSidebar">
        
        <div class="sidebar-header text-center mb-4">
            <div class="logo mb-2">
                <i class="bi bi-laptop"></i>
            </div>
            <h4>Perpustakaan</h4>
            <p>Sistem Perpustakaan</p>
        </div>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'admin' && !$this->uri->segment(2) ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'buku' ? 'active' : '' ?>" href="<?= site_url('buku') ?>">
                    <i class="bi bi-book"></i>
                    <span>Kelola Buku</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'anggota' ? 'active' : '' ?>" href="<?= site_url('anggota') ?>">
                    <i class="bi bi-people"></i>
                    <span>Kelola Anggota</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'transaksi' ? 'active' : '' ?>" href="<?= site_url('transaksi') ?>">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transaksi</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'laporan') ? 'active' : '' ?>" href="<?= base_url('laporan') ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan Transaksi</span>
                </a>
            </li>

            <li class="nav-item mt-4">
                <a class="nav-link logout" href="<?= site_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>
    </nav>


    <div class="main-content">

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

<style>
body {
    background: #f3f3f3;
    overflow-x: hidden; /* Mencegah layar bisa digeser ke samping */
}

/* SIDEBAR FLOATING (Mode Desktop) */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #00b964, #00584a);
    position: fixed;
    top: 20px;
    left: 20px;
    height: calc(100vh - 40px);
    padding: 25px 20px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    z-index: 1050;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); /* Animasi mulus */
}

/* HEADER */
.sidebar-header h4 { color: white; font-weight: 700; }
.sidebar-header p { color: #ddd; font-size: 0.85rem; }
.logo i { font-size: 48px; color: white; }

/* NAV LINK */
.sidebar .nav-link {
    color: #c7d2fe;
    padding: 12px 15px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.3s;
}
.sidebar .nav-link i { font-size: 18px; }

/* HOVER + ACTIVE */
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: rgba(255,255,255,0.15);
    color: white;
}

/* LOGOUT */
.sidebar .logout { color: #ff7675; }
.sidebar .logout:hover { background: rgba(255,0,0,0.15); }

/* MAIN CONTENT (Mode Desktop) */
.main-content {
    margin-left: 300px;
    padding: 30px;
    transition: margin-left 0.4s;
}

/* Tombol Toggle disembunyikan di Desktop */
.mobile-toggle {
    display: none;
}

/* =======================================================
   MODE MOBILE (Layar di bawah 768px / Seukuran HP)
   ======================================================= */
@media (max-width: 768px) {
    /* 1. Sembunyikan sidebar ke luar layar kiri */
    .sidebar {
        left: -300px;
        top: 0;
        height: 100vh;
        border-radius: 0 20px 20px 0; /* Pinggiran melengkung sebelah kanan saja */
    }

    /* Class tambahan yang akan dipanggil JavaScript saat tombol diklik */
    .sidebar.show-sidebar {
        left: 0;
    }

    /* 2. Main content memenuhi seluruh layar */
    .main-content {
        margin-left: 0;
        padding: 60px 15px 20px 15px; /* Tambah jarak atas supaya tidak tertutup tombol menu */
    }

    /* 3. Munculkan dan Desain Tombol Menu Melayang */
    .mobile-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #00b964, #009e55);
        color: white;
        border: none;
        border-radius: 12px;
        width: 45px;
        height: 45px;
        box-shadow: 0 4px 15px rgba(0, 185, 100, 0.4);
        z-index: 1040;
    }

    /* 4. Lapisan Gelap Penutup Layar Belakang */
    .sidebar-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(2px);
        z-index: 1045;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
    }

    .sidebar-overlay.show-overlay {
        opacity: 1;
        visibility: visible;
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById('mainSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggleBtn && sidebar && overlay) {
        // Jika tombol diklik, munculkan/sembunyikan sidebar & layar gelap
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show-sidebar');
            overlay.classList.toggle('show-overlay');
        });

        // Jika layar gelap di luar sidebar diklik, tutup sidebarnya
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show-sidebar');
            overlay.classList.remove('show-overlay');
        });
    }
});
</script>