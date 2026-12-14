<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);

if(isset($_POST['update'])){

    $kriKodeLama = $_POST['kriKodeLama'];
    $kriKode     = $_POST['kriKode'];
    $kriNama     = $_POST['kriNama'];
    $kriKategori = $_POST['kriKategori'];
    $kriBobot    = $_POST['kriBobot'];

    $query = mysqli_query(
        $conn,
        "UPDATE ta_kriteria
         SET
            kriteria_kode='$kriKode',
            kriteria_nama='$kriNama',
            kriteria_kategori='$kriKategori',
            kriteria_bobot='$kriBobot',
            updated_at=NOW()
         WHERE kriteria_kode='$kriKodeLama'"
    );

    if($query){

        header("Location:kriteriaView.php?pesan=update");
        exit;

    }else{

        die("MySQL Error : ".$conn->error);

    }

}