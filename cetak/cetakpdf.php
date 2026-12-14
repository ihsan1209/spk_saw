<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin', 'kepala_sekolah']);
include '../tools/saw_proses.php';
include '../blade/header.php';
?>

<style>
@page{
    size:A4 portrait;
    margin:10mm;
}

body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    font-size:12px;
}

.container-print{
    width:190mm;
    margin:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:12px;
}

table th,
table td{
    border:1px solid #000;
    padding:5px;
}

th{
    background:#dbe9ff !important;
}

.text-center{
    text-align:center;
}

.text-right{
    text-align:right;
}

h2,h3,h4,h5,p{
    margin:4px 0;
}
</style>

<div class="container mt-3">

    <!-- LOGO -->
    <div class="text-center">
        <img src="../img/logomts.jpg" width="50">

        <h3 class="fw-bold mt-2 mb-0">
            MTs AL-MUHAJIRRIN
        </h3>

        <h3 class="fw-bold text-primary mb-0">
            SISWA TERBAIK
        </h3>

        <h5 class="text-secondary">
            METODE SIMPLE ADDITIVE WEIGHTING (SAW)
        </h5>

        <h6>
            Tahun Ajaran 2026 / 2027
        </h6>
    </div>

    <hr>

    <div class="row text-center mb-4">
    <div class="col-6">
        <div class="border bg-primary text-white p-2">
            Semester Genap
        </div>
    </div>

    <div class="col-6">
        <div class="border bg-primary text-white p-2">
            <?= date('F Y'); ?>
        </div>
    </div>

    </div>
    <table class="table table-bordered text-center">
    <thead class="table-primary">
        <tr>
            <th width="10%">No</th>
            <th>Nama Siswa</th>
            <th width="30%">Keputusan</th>
        </tr>
    </thead>

    <tbody>
        <?php
    $ranking=1;
    foreach($ranks as $r){
    ?>
        <tr>
        <td><?= $ranking ?></td>
        <td class="text-start">
            <?= $r['nama_siswa'] ?>
        </td>

        <td>
            <?php
            if($ranking<=3){
                echo "Direkomendasikan";
            }else{
                echo "Tidak Direkomendasikan";
            }
            ?>
        </td>
        </tr>

        <?php
        $ranking++;
        if($ranking>10){
            break;
        }
        }
        ?>
    </tbody>
    </table>

    <div class="mt-5">

    <div class="text-end">

        Bekasi,

        <?= date('d F Y'); ?>

        <br><br><br><br>

        <b>

            Kepala Madrasah

        </b>

    </div>

</div>

<script>
    window.print();
</script>