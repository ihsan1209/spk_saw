<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);

if(isset($_POST['nis']) && !empty($_POST['nis'])){

    foreach($_POST['nis'] as $nis){

        mysqli_query(
            $conn,
            "DELETE FROM tb_nilai
             WHERE nis='$nis'"
        );

        mysqli_query(
            $conn,
            "DELETE FROM tb_data_siswa
             WHERE nis='$nis'"
        );

    }

}

header("Location: alternatifView.php?pesan=hapus");

exit();

?>