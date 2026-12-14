<?php
// header
include '../blade/header.php';
require_once '../tools/auth.php';
checkRole(['admin', 'kepala_sekolah']);
// Panggil sidebar di luar struktur card/konten utama
include '../blade/nav.php'; 
include '../tools/saw_proses.php';
?>

<style>
    body {
        background-color: #f4f7f6;
    }
    .main-content{
    margin-left:260px;
    padding:22px;
    min-height:100vh;
    transition:all .3s ease;
    }
    .main-content.full{
        margin-left:0;
    }
    .card {
        border-radius: 12px;
    }
    .table {
        font-size: 13px;
    }
    .table th {
        font-weight: 600;
        color: #495057;
    }
    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
    }
</style>

<div class="main-content">
    
    <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
        <div>
            <h4 class="fw-bold text-uppercase mb-1" style="font-size:24px; color:#2c3e50;">
                Hasil Perangkingan
            </h4>
            <p class="text-muted mb-0">Metode Simple Additive Weighting (SAW) - MTs Al-Muhajirin</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary shadow-sm px-4 rounded-pill" onclick="window.open('../cetak/cetakPDF.php', '_blank')">
                <i class="bi bi-printer-fill me-2"></i>Cetak PDF
            </button>
        </div>
    </div>

    <div class="card border-0 shadow mb-5" style="border-top: 4px solid #198754 !important;">
        <div class="card-header bg-white pt-3 pb-2 border-bottom">
            <h5 class="fw-bold text-success mb-0" style="font-size:18px;"><i class="bi bi-trophy-fill me-2"></i>Hasil Akhir (Ranking)</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-success">
                        <tr>
                            <th width="10%" class="py-3">Ranking</th>
                            <th width="15%" class="py-3">NIS</th>
                            <th class="py-3 text-start px-4">Nama Siswa</th>
                            <th width="15%" class="py-3">Nilai Akhir</th>
                            <th width="25%" class="py-3">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ranking = 1;
                        // Mengurutkan dari nilai terbesar ke terkecil

                        foreach (array_slice($ranks, 0, 10) as $r) {
                        ?>
                            <tr>
                                <td>
                                    <?php if($ranking == 1) { ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6">#<?= $ranking; ?></span>
                                    <?php } else { ?>
                                        <span class="fw-bold fs-6 text-secondary">#<?= $ranking; ?></span>
                                    <?php } ?>
                                </td>
                                <td><span class="badge bg-secondary px-3 py-2 rounded-pill"><?= $r['nis']; ?></span></td>
                                <td class="text-start px-4 fw-bold text-dark"><?= $r['nama_siswa']; ?></td>
                                <td><span class="fw-bold fs-6 text-primary"><?= number_format($r['hasilSum'], 3); ?></span></td>
                                <td>
                                    <?php if($ranking <= 3) { ?>
                                        <span class="badge bg-success px-4 py-2 rounded-pill shadow-sm">Direkomendasikan</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger px-4 py-2 rounded-pill shadow-sm">Tidak Direkomendasikan</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php 
                            $ranking++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include '../blade/footer.php' ?>