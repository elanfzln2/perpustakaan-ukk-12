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
            <p>Digital Sistem</p>
        </div>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                 <a class="nav-link <?= ($this->uri->segment(2) == 'profil') ? 'active' : '' ?>" href="<?= base_url('peminjaman/profil') ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Profil Saya</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'siswa' ? 'active' : '' ?>" href="<?= base_url('siswa') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(1) == 'peminjaman' && $this->uri->segment(2) != 'riwayat' ? 'active' : '' ?>" href="<?= base_url('peminjaman') ?>">
                    <i class="bi bi-book"></i>
                    <span>Pinjam Buku</span>
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?= $this->uri->segment(2) == 'riwayat' ? 'active' : '' ?>" href="<?= base_url('peminjaman/riwayat') ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Peminjaman</span>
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
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" style="border-radius: 10px;">
                <i class="bi bi-check-circle me-2"></i>
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" style="border-radius: 10px;">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

<style>
body {
    background: #f1f1f1;
    overflow-x: hidden; /* Mencegah layar bisa digeser ke samping */
}

/* SIDEBAR FLOATING */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #00b964, #00584a);
    position: fixed;
    top: 20px;
    left: 20px;
    height: calc(100vh - 40px);
    padding: 25px 20px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); 
    z-index: 1050;
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); /* Animasi mulus */
}

/* HEADER */
.sidebar-header h4 { color: white; font-weight: 700; }
.sidebar-header p { color: rgba(255, 255, 255, 0.8); font-size: 0.85rem; }
.logo i { font-size: 48px; color: #ffffff; }

/* NAV */
.sidebar .nav-link {
    color: #ffffff;
    padding: 12px 15px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.3s ease;
    font-weight: 500;
}

.sidebar .nav-link i { font-size: 18px; }

/* HOVER + ACTIVE */
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    transform: translateX(5px); 
}

/* LOGOUT */
.sidebar .logout { color: #ff7675; }
.sidebar .logout:hover { background: rgba(255, 0, 0, 0.15); color: #ff7675; }

/* MAIN CONTENT */
.main-content {
    margin-left: 300px;
    padding: 30px;
    color: #333; 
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
    .sidebar {
        left: -300px;
        top: 0;
        height: 100vh;
        border-radius: 0 20px 20px 0; 
    }

    .sidebar.show-sidebar {
        left: 0;
    }

    .main-content {
        margin-left: 0;
        padding: 60px 15px 20px 15px; 
    }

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
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show-sidebar');
            overlay.classList.toggle('show-overlay');
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show-sidebar');
            overlay.classList.remove('show-overlay');
        });
    }
});
</script>