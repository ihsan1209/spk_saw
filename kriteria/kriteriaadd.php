<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);

if(isset($_POST['save'])){

    $kriKode      = $_POST['kriKode'];
    $kriNama      = $_POST['kriNama'];
    $kriKategori  = $_POST['kriKategori'];
    $kriBobot     = (int) $_POST['kriBobot']; // Pastikan bernilai integer (1, 2, atau 3)

    if($kriKategori=="benefit" || $kriKategori=="cost"){

        $query = mysqli_query(
            $conn,
            "INSERT INTO ta_kriteria(
                kriteria_kode,
                kriteria_nama,
                kriteria_kategori,
                kriteria_bobot
            )
            VALUES(
                '$kriKode',
                '$kriNama',
                '$kriKategori',
                '$kriBobot'
            )"
        );

        if($query){
            // Diperbarui agar parameter sesuai dengan alert di view (pesan=tambah)
            header("Location:kriteriaview.php?pesan=tambah");
            exit;

        }else{

            die("MySQL Error : ".$conn->error);

        }

    }else{

        header("Location:kriteriaview.php?pesan=gagal");
        exit;

    }

}
?>