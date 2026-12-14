<?php 
require_once '../tools/auth.php';
// header
include '../blade/header.php'; 
// Panggil sidebar di luar struktur konten utama
include '../blade/nav.php'; 
?>

<style>
    body {
        background-color: #f4f7f6;
    }
    .main-content {
        margin-left: 260px;
        padding: 30px;
        min-height: 100vh;
        transition: all 0.3s ease-in-out;
    }
    .main-content.expand{
    margin-left:80px;
    }
    /* Styling khusus untuk Banner Welcome */
    .welcome-banner {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        border-radius: 16px;
        position: relative;
        overflow: hidden;
    }
    /* Efek bayangan dekoratif di dalam banner */
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .home-logo {
        max-width: 90px;
        height: auto;
        object-fit: contain;
    }

    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
    }
</style>

<div class="main-content">

    <div class="welcome-banner p-5 mb-4 shadow-sm">
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-lg-9">
                <p class="text-white-50 fw-semibold mb-1 text-uppercase tracking-wide">Dashboard Aplikasi</p>
                <h2 class="fw-bold mb-2">Sistem Pendukung Keputusan</h2>
                <h4 class="mb-3 text-light fw-normal">Pemilihan Siswa Terbaik MTs Al-Muhajirin</h4>
                <p class="mb-0 text-white-50" style="max-width: 600px;">
                    Sistem ini membantu proses seleksi dan pengambilan keputusan secara objektif menggunakan perhitungan matematis.
                </p>
            </div>
            <div class="col-lg-3 text-end d-none d-lg-block">
            </div>
        </div>
    </div>

    <div class="row align-items-stretch">
        
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 d-flex justify-content-center align-items-center">
                            <i class="bi bi-info-square-fill text-primary fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Tentang Metode SAW</h5>
                    </div>
                    
                    <p class="text-secondary lh-lg" style="text-align: justify;">
                        Metode <strong>Simple Additive Weighting (SAW)</strong> merupakan suatu metode untuk menentukan opsi alternatif keputusan yang paling optimal dari alternatif-alternatif yang ada dengan kriteria yang sudah ditentukan. Metode SAW sering juga dikenal dengan istilah sistem pembobotan. 
                    </p>
                    <p class="text-secondary lh-lg mb-0" style="text-align: justify;">
                        Metode ini dirancang untuk menentukan nilai bobot dari seluruh atribut atau kriteria yang telah ditentukan. Setelah itu, sistem akan melakukan proses perhitungan matematis dan normalisasi matriks untuk menghasilkan perankingan. Tujuannya adalah untuk menyeleksi atau memilih alternatif terbaik dari sejumlah kandidat yang dievaluasi secara akurat.
                    </p>
                </div>
            </div>
        </div>

        <!-- <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center text-center">
                    
                    <div class="bg-light p-3 rounded-circle mb-4 shadow-sm" style="border: 2px dashed #dee2e6;">
                        <img src="../img/logo-baru.jpg" class="home-logo rounded-circle" alt="Logo Instansi">
                    </div>
                    
                    <h5 class="fw-bold text-dark mb-1">MTs Al-Muhajirrin</h5>
                    <p class="text-muted small mb-3">Sistem Pengambilan Keputusan</p>
                    
                    <a href="../alternatif/alternatifView.php" class="btn btn-outline-primary rounded-pill px-4 shadow-sm w-100">
                        Mulai Kelola Data
                    </a>
                </div>
            </div>
        </div>
        
    </div>

</div>

<?php include '../blade/footer.php' ?>