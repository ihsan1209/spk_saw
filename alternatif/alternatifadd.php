<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);

mysqli_begin_transaction($conn);

try{

    // Ambil data dari form
    $nis  = trim($_POST['nis']);
    $nama = trim($_POST['nama_siswa']);

    // ==========================
    // VALIDASI NILAI KRITERIA
    // ==========================
    $kriteria = mysqli_query(
        $conn,
        "SELECT *
         FROM ta_kriteria
         ORDER BY kriteria_kode ASC"
    );

    while($k = mysqli_fetch_assoc($kriteria)){

    $kode = $k['kriteria_kode'];

    $nilai = isset($_POST['nilai'][$kode])
        ? (float) $_POST['nilai'][$kode]
        : null;

    if($nilai === null){
        throw new Exception("nilai_kosong");
    }

    // C2 dan C5
    if(in_array($kode, ['C2','C5'])){

        if($nilai < 0 || $nilai > 1){
            throw new Exception("nilai_tidak_valid");
        }

    }else{

        // C1, C3, C4
        if($nilai < 0 || $nilai > 100){
            throw new Exception("nilai_tidak_valid");
        }

    }

}

    // ==========================
    // CEK NIS
    // ==========================
    $cek = mysqli_query(
        $conn,
        "SELECT *
         FROM tb_data_siswa
         WHERE nis='$nis'"
    );

    if(mysqli_num_rows($cek) > 0){
        throw new Exception("nis_sudah_ada");
    }

    // ==========================
    // SIMPAN DATA SISWA
    // ==========================
    if(!mysqli_query(
        $conn,
        "INSERT INTO tb_data_siswa(nis,nama_siswa)
         VALUES('$nis','$nama')"
    )){
        throw new Exception("gagal");
    }

    // ==========================
    // SIMPAN NILAI
    // ==========================
    $kriteria = mysqli_query(
        $conn,
        "SELECT *
         FROM ta_kriteria
         ORDER BY kriteria_kode ASC"
    );

    while($k = mysqli_fetch_assoc($kriteria)){

        $kode = $k['kriteria_kode'];

        $nilai = trim($_POST['nilai'][$kode]);

        $nilai_id = $nis.$kode;

        if(!mysqli_query(
            $conn,
            "INSERT INTO tb_nilai(
                nilai_id,
                nis,
                kriteria_kode,
                nilai
            )
            VALUES(
                '$nilai_id',
                '$nis',
                '$kode',
                '$nilai'
            )"
        )){
            throw new Exception("gagal");
        }

    }

    // ==========================
    // SIMPAN PERMANEN
    // ==========================
    mysqli_commit($conn);

    header("Location: alternatifView.php?pesan=berhasil");
    exit();

}catch(Exception $e){

    // Batalkan semua perubahan
    mysqli_rollback($conn);

    header("Location: alternatifView.php?pesan=".$e->getMessage());
    exit();

}