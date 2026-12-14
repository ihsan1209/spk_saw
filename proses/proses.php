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
    .main-content {
        margin-left: 260px;
        padding: 22px;
        min-height: 100vh;
        transition: all .3s ease;
        font-size: 0.85rem;
    }
    .main-content.full {
        margin-left: 0;
    }
    .main-content h4 {
        font-size: 1.25rem !important; 
    }

    .main-content p.text-muted {
        font-size: 0.8rem !important;
    }
    .card {
        border-radius: 10px;
    }
    
    .main-content .card-body {
        padding: 20px !important;
    }

    .main-content .card-header {
        padding-top: 10px !important;
        padding-bottom: 8px !important;
    }

    .main-content .card-header h6 {
        font-size: 0.95rem !important;
    }
    .main-content .form-select {
        font-size: 0.8rem !important;
        padding: 4px 10px !important;
    }
    .main-content table th {
        font-size: 0.82rem !important;
        padding: 10px 8px !important;
        font-weight: 600 !important;
        color: #495057;
    }

    .main-content table td {
        font-size: 0.8rem !important;
        padding: 8px 6px !important;
    }

    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
    }
</style>

<div class="main-content">
    
    <div class="mb-4 border-bottom pb-3">
        <div>
            <h4 class="fw-bold text-uppercase mb-1" style="color: #2c3e50;">Hasil Proses Perhitungan</h4>
            <p class="text-muted mb-0">Metode Simple Additive Weighting (SAW) - MTs Al-Muhajirin</p>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-3">
    <label class="me-2 mt-1 fw-semibold">
        Tampilkan
    </label>

    <select class="form-select w-auto" id="jumlahData">
        <option value="10">10</option>
        <option value="20">20</option>
        <option value="50">50</option>
        <option value="100">100</option>
        <option value="-1">Semua</option>
    </select>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white pt-3 pb-2 border-bottom">
            <h6 class="fw-bold text-primary mb-0">1. Matrix Keputusan (Data Awal)</h6>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered" id="tableMatrix">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle" width="5%">No</th>
                            <th rowspan="2" class="align-middle text-start px-3" width="25%">Nama Siswa</th>
                            <th colspan="<?= $kriteriaRows; ?>">Kriteria</th>
                        </tr>
                        <tr>
                            <?php foreach($kriteria_arr as $kode => $k) { ?>
                                <td class="fw-semibold text-secondary bg-light"><?= $k['kriteria_nama']; ?> (<?= $kode ?>)</td>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($siswa_arr as $s) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="text-start px-3 fw-semibold text-dark"><?= $s['nama_siswa'] ?></td>
                                <?php foreach($kriteria_arr as $kode => $k) { 
                                    $val = isset($s['nilai'][$kode]) ? (float)$s['nilai'][$kode] : 0;
                                ?>
                                    <td><?= number_format($val, 2) ?></td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white pt-3 pb-2 border-bottom">
            <h6 class="fw-bold text-primary mb-0">2. Normalisasi Matrix</h6>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered" id="tableNormalisasi">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle" width="5%">No</th>
                            <th rowspan="2" class="align-middle text-start px-3" width="25%">Nama Siswa</th>
                            <th colspan="<?= $kriteriaRows; ?>">Kriteria</th>
                        </tr>
                        <tr>
                            <?php foreach($kriteria_arr as $kode => $k) { ?>
                                <td class="fw-semibold text-secondary bg-light"><?= $k['kriteria_nama']; ?> (<?= $kode ?>)</td>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($siswa_arr as $key => $s) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="text-start px-3 fw-semibold text-dark"><?= $s['nama_siswa'] ?></td>
                                <?php foreach($kriteria_arr as $kode => $k) {
                                    $hasil_normalisasi = isset($s['normalisasi'][$kode])
                                        ? $s['normalisasi'][$kode]
                                        : 0;
                                ?>
                                    <td><?= number_format($hasil_normalisasi,3) ?></td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white pt-3 pb-2 border-bottom">
            <h6 class="fw-bold text-primary mb-0">3. Hasil Preferensi & Perhitungan Nilai Akhir</h6>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered" id="tablePreferensi">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle" width="5%">No</th>
                            <th rowspan="2" class="align-middle text-start px-3" width="25%">Nama Siswa</th>
                            <th colspan="<?= $kriteriaRows; ?>">Kriteria</th>
                            <th rowspan="2" class="align-middle bg-primary text-white fw-bold">Nilai Akhir</th>
                        </tr>
                        <tr>
                            <?php foreach($kriteria_arr as $kode => $k) { ?>
                                <td class="fw-semibold text-secondary bg-light"><?= $k['kriteria_nama']; ?> (<?= $kode ?>)</td>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        foreach($siswa_arr as $s){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="text-start px-3 fw-semibold text-dark">
                                <?= $s['nama_siswa']; ?>
                            </td>
                            <?php foreach($kriteria_arr as $kode=>$k){ ?>
                                <td>
                                    <?= number_format($s['preferensi'][$kode],3); ?>
                                </td>
                            <?php } ?>
                            <td class="fw-bold text-primary bg-light">
                                <?= number_format($s['hasilSum'],3); ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script>
function tampilkanBaris(idTable, jumlah){

    let table = document.getElementById(idTable);

    let rows = table.getElementsByTagName("tbody")[0].rows;

    for(let i=0;i<rows.length;i++){

        if(jumlah==-1){

            rows[i].style.display="";

        }else{

            rows[i].style.display =
                i < jumlah ? "" : "none";

        }

    }

}

document.getElementById("jumlahData").addEventListener("change",function(){

    let jumlah=parseInt(this.value);

    tampilkanBaris("tableMatrix",jumlah);

    tampilkanBaris("tableNormalisasi",jumlah);

    tampilkanBaris("tablePreferensi",jumlah);

});

window.onload=function(){

    tampilkanBaris("tableMatrix",10);

    tampilkanBaris("tableNormalisasi",10);

    tampilkanBaris("tablePreferensi",10);

}
</script>
<?php include '../blade/footer.php' ?>