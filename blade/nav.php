<div id="sidebar" class="sidebar-wrapper text-white d-flex flex-column p-3">
    
    <!-- Brand / Logo & Toggle Button -->
    <div class="sidebar-brand d-flex align-items-center justify-content-between mb-4 mt-3">
        <div class="d-flex align-items-center brand-logo-group">
            <div class="brand-icon me-2">
                <img src="../img/logo.png" alt="Logo" width="40" height="40">
            </div>
            <div class="d-flex flex-column justify-content-center">
                <h5 class="fw-bold mb-0 text-white letter-spacing" style="font-size: 1.1rem;">SPK - SAW</h5>
                <small class="text-white-50" style="font-size: 0.7rem;">Decision Support System</small>
            </div>
        </div>
        <!-- Tombol Toggle Garis Tiga (Hamburger) -->
        <i class="bi bi-list fs-3 text-white" id="sidebarToggle" style="cursor: pointer; transition: 0.3s;"></i>
    </div>
    
    <!-- Garis Pembatas -->
    <hr class="border-secondary mt-0 mb-4 opacity-25 sidebar-divider">

    <!-- Menu Links -->
    <ul class="nav nav-pills flex-column mb-auto" id="menu">
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="../home/home.php">
                <i class="bi bi-grid-1x2-fill me-3 fs-5"></i>
                <span class="fw-medium">Beranda</span>
            </a>
        </li>
        <?php if(in_array($_SESSION['role'], ['admin', 'kepala_sekolah'])): ?>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="../kriteria/kriteriaview.php">
                <i class="bi bi-clipboard-data-fill me-3 fs-5"></i>
                <span class="fw-medium">Data Kriteria</span>
            </a>
        </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="../alternatif/alternatifview.php">
                <i class="bi bi-people-fill me-3 fs-5"></i>
                <span class="fw-medium">Data Alternatif</span>
            </a>
        </li>

        <?php if(in_array($_SESSION['role'], ['admin', 'kepala_sekolah'])): ?>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="../proses/proses.php">
                <i class="bi bi-gear-fill me-3 fs-5"></i>
                <span class="fw-medium">Hasil Proses</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="../ranking/ranking.php">
                <i class="bi bi-trophy-fill me-3 fs-5"></i>
                <span class="fw-medium">Hasil Ranking</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <!-- User Profile & Logout -->
    <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 profile-section">
        <div class="profile-content d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center profile-details">
                <div class="bg-primary rounded-circle me-3 d-flex justify-content-center align-items-center shadow-sm" style="width: 42px; height: 42px;">
                    <i class="bi bi-person-fill text-white fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white fs-6 fw-semibold" style="font-size: 0.9rem !important;">
                        <?= isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'User' ?>
                    </h6>
                    <div class="d-flex align-items-center">
                        <span class="bg-success rounded-circle me-2" style="width: 8px; height: 8px;"></span>
                        <small class="text-white-50 text-capitalize" style="font-size: 0.75rem;">
                            <?= isset($_SESSION['role']) ? str_replace('_', ' ', $_SESSION['role']) : 'Online' ?>
                        </small>
                    </div>
                </div>
            </div>
            <a href="/spk_saw/logout/logout.php" class="logout-btn fs-4 text-decoration-none">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

</div>

<style>
    /* --- STATE DEFAULT (SIDEBAR LEBAR) --- */
    .sidebar-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        z-index: 1000;
        overflow-y: auto;
        background: linear-gradient(180deg, #1e1e2f 0%, #2a2a4a 100%);
        box-shadow: 4px 0 20px rgba(0,0,0,0.08);
        transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .letter-spacing {
        letter-spacing: 1px;
    }

    .nav-item {
        margin-bottom: 6px;
    }

    .nav-link {
        border-radius: 8px;
        transition: all 0.3s ease;
        padding: 12px 15px;
        color: #fff !important;
        opacity: 0.7;
        font-size: 14px;
    }
    
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08); 
        opacity: 1;
        transform: translateX(4px); 
    }

    /* --- Menu Aktif (Latar belakang biru seperti di gambar 1) --- */
    .nav-link.active {
        background: #0d6efd !important;
        color: #ffffff !important; 
        opacity: 1;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        transform: translateX(0);
    }

    .nav-link.active i, .nav-link.active span {
        color: #ffffff !important;
        font-weight: 600 !important;
    }

    .profile-content {
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .logout-btn {
        color: #fff;
        opacity: 0.8;
        transition: 0.3s;
    }

    .logout-btn:hover {
        opacity: 1;
        color: #ff4757;
    }

    /* --- STATE COLLAPSED (SIDEBAR RAMPING/KECIL) --- */
    .sidebar-wrapper.collapsed {
        width: 80px;
        padding: 15px 10px !important;
    }

    /* Menyembunyikan Logo & Teks Brand */
    .sidebar-wrapper.collapsed .brand-logo-group {
        display: none !important;
    }

    .sidebar-wrapper.collapsed .sidebar-brand {
        justify-content: center !important;
        margin-bottom: 20px !important;
    }

    .sidebar-wrapper.collapsed .sidebar-divider {
        margin-bottom: 20px !important;
    }

    /* Merubah menu menjadi icon-only berbentuk kotak (Center) */
    .sidebar-wrapper.collapsed .nav-link {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        padding: 0;
        border-radius: 12px;
    }

    .sidebar-wrapper.collapsed .nav-link i {
        margin-right: 0 !important;
        font-size: 1.3rem;
    }

    .sidebar-wrapper.collapsed .nav-link span {
        display: none; /* Sembunyikan teks menu */
    }

    /* Profil & Logout bagian bawah di collapsed mode */
    .sidebar-wrapper.collapsed .profile-details {
        display: none !important;
    }

    .sidebar-wrapper.collapsed .profile-content {
        background: transparent;
        padding: 0;
        justify-content: center !important;
    }

    .sidebar-wrapper.collapsed .logout-btn {
        background-color: rgba(255, 255, 255, 0.07);
        width: 50px;
        height: 50px;
        display: flex !important;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: 0.3s;
    }

    .sidebar-wrapper.collapsed .logout-btn:hover {
        background-color: #ff4757;
        color: #fff !important;
    }

    /* --- PENYESUAIAN KONTEN UTAMA WEB --- */
    /* Menargetkan pembungkus halaman utama Anda agar ikut bergeser secara halus */
    .main-content, #content, main, .content-wrapper {
        margin-left: 250px;
        transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-content.collapsed, #content.collapsed, main.collapsed, .content-wrapper.collapsed {
        margin-left: 80px;
    }
</style>

<!-- SCRIPT UNTUK MENU AKTIF & TOGGLE SIDEBAR -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. OTOMATISASI MENU AKTIF (Mendeteksi Halaman Sekarang)
        const currentPath = window.location.pathname; // Hanya mengambil path URL-nya saja
        const navLinks = document.querySelectorAll("#menu .nav-link");

        navLinks.forEach(link => {
            // Mengubah href relative ('../home/home.php') menjadi absolute path, lalu dicocokkan
            const linkPath = new URL(link.href, window.location.origin).pathname;
            
            // Jika path halaman saat ini sama dengan path pada link navbar
            if (currentPath === linkPath) {
                link.classList.add("active");
            }
        });

        // 2. DETEKSI KLIK TOMBOL HAMBURGER
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("sidebarToggle");

        // Cari pembungkus halaman utama Anda di dokumen (mencari selector paling umum)
        const mainContent = document.querySelector(".main-content") || 
                            document.querySelector("#content") || 
                            document.querySelector("main") || 
                            document.querySelector(".content-wrapper");

        if (toggleBtn) {
            toggleBtn.addEventListener("click", () => {
                // Toggle class 'collapsed' pada sidebar
                sidebar.classList.toggle("collapsed");
                
                // Toggle class 'collapsed' pada area konten utama agar ikut melebar/menyempit
                if (mainContent) {
                    mainContent.classList.toggle("collapsed");
                }
            });
        }
    });
</script>