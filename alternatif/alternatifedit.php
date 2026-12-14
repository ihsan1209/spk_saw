<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin', 'guru']);

mysqli_begin_transaction($conn);

try{

    // ==========================
    // AMBIL DATA
    // ==========================
    $nis_lama = trim($_POST['nis_lama']);
    $nis      = trim($_POST['nis']);
    $nama     = trim($_POST['nama_siswa']);

    // ==========================
    // CEK NIS BARU
    // ==========================
    if($nis != $nis_lama){

        $cek = mysqli_query(
            $conn,
            "SELECT *
             FROM tb_data_siswa
             WHERE nis='$nis'"
        );

        if(mysqli_num_rows($cek) > 0){
            throw new Exception("nis_sudah_ada");
        }

    }

    // ==========================
    // VALIDASI NILAI
    // ==========================
    foreach($_POST['nilai'] as $kode => $nilai){

        $nilai = (float)$nilai;

        // C2 & C5 (Cost)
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
    // UPDATE DATA SISWA
    // ==========================
    $sql = "
        UPDATE tb_data_siswa
        SET
            nis='$nis',
            nama_siswa='$nama',
            updated_at=NOW()
        WHERE nis='$nis_lama'
    ";

    if(!mysqli_query($conn, $sql)){
        throw new Exception(mysqli_error($conn));
    }

    // ==========================
    // UPDATE NIS DI TB_NILAI
    // ==========================
    $sql = "
        UPDATE tb_nilai
        SET
            nis='$nis',
            nilai_id=CONCAT('$nis', kriteria_kode)
        WHERE nis='$nis_lama'
    ";

    if(!mysqli_query($conn, $sql)){
        throw new Exception(mysqli_error($conn));
    }

    // ==========================
    // UPDATE NILAI
    // ==========================
    foreach($_POST['nilai'] as $kode => $nilai){

        $nilai = (float)$nilai;

        $sql = "
            UPDATE tb_nilai
            SET nilai='$nilai'
            WHERE
                nis='$nis'
            AND
                kriteria_kode='$kode'
        ";

        if(!mysqli_query($conn, $sql)){
            throw new Exception(mysqli_error($conn));
        }

    }

    // ==========================
    // SIMPAN PERUBAHAN
    // ==========================
    mysqli_commit($conn);

    header("Location: alternatifView.php?pesan=update");
    exit();

}catch(Exception $e){

    mysqli_rollback($conn);

    header("Location: alternatifView.php?pesan=".$e->getMessage());
    exit();

}