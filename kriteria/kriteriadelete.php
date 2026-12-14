<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);

$kode = $_GET['kode'];

// Hapus seluruh nilai yang menggunakan kriteria tersebut
mysqli_query(
    $conn,
    "DELETE FROM tb_nilai
     WHERE kriteria_kode='$kode'"
);

// Hapus data kriteria
$query = mysqli_query(
    $conn,
    "DELETE FROM ta_kriteria
     WHERE kriteria_kode='$kode'"
);

if($query){

    header("Location:kriteriaView.php?pesan=hapus");
    exit;

}else{

    die("MySQL Error : ".$conn->error);

}