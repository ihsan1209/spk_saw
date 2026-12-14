<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);
require '../vendor/autoload.php';

$cekKriteria = mysqli_query($conn, "SELECT * FROM ta_kriteria");
if(mysqli_num_rows($cekKriteria) == 0){
    header("Location: alternatifView.php?pesan=belum_ada_kriteria");
    exit();
}

use PhpOffice\PhpSpreadsheet\IOFactory;

$file = $_FILES['file_excel']['tmp_name'];
$spreadsheet = IOFactory::load($file);
$sheet = $spreadsheet->getActiveSheet()->toArray();

mysqli_begin_transaction($conn);

// 1. Ambil daftar kriteria berdasarkan KODE (Dibuat huruf besar semua agar tidak error)
$kriteria = [];
$qKriteria = mysqli_query($conn, "SELECT * FROM ta_kriteria");
while($k = mysqli_fetch_assoc($qKriteria)){
    // Memasukkan C1, C2 dst ke dalam array
    $kriteria[strtoupper($k['kriteria_kode'])] = $k['kriteria_kode'];
}

// Header Excel (Baris pertama)
$header = $sheet[0];

// Looping data siswa dimulai dari baris ke-2 (index 1)
for($i=1; $i<count($sheet); $i++){
    $row = $sheet[$i];
    if(empty($row[0])) continue;

    $nis  = trim($row[0]);
    $nama = trim($row[1]);

    // 2. Simpan Data Siswa JIKA BELUM ADA, atau UPDATE timestamp jika sudah ada
    $cekSiswa = mysqli_query($conn, "SELECT nis FROM tb_data_siswa WHERE nis='$nis'");
    if(mysqli_num_rows($cekSiswa) == 0){
        mysqli_query($conn, "INSERT INTO tb_data_siswa(nis,nama_siswa) VALUES('$nis','$nama')");
    } else {
        mysqli_query($conn, "UPDATE tb_data_siswa SET nama_siswa='$nama', updated_at=NOW() WHERE nis='$nis'");
    }

    // 3. Masukkan Nilai Kriteria (Dimulai dari kolom ke-3 / index 2)
    for($c=2; $c<count($header); $c++){
        // Ambil judul kolom dari Excel (jadikan huruf besar agar cocok dengan C1, C2)
        $namaKriteriaExcel = strtoupper(trim($header[$c]));

        // Jika judul kolom Excel ada di dalam database
        if(isset($kriteria[$namaKriteriaExcel])){
            $kodeKriteria = $kriteria[$namaKriteriaExcel];
            
            // Ambil nilai dari Excel, jika kosong set 0
            $nilai = isset($row[$c]) ? trim($row[$c]) : 0;
            if($nilai == "") $nilai = 0;

            // Cek apakah nilai untuk NIS dan Kriteria ini sudah ada di database
            $cekNilai = mysqli_query($conn, "SELECT * FROM tb_nilai WHERE nis='$nis' AND kriteria_kode='$kodeKriteria'");

            if(mysqli_num_rows($cekNilai) > 0){
                // JIKA SUDAH ADA: Update/Timpa datanya (Mencegah error karena sisa data lama)
                mysqli_query($conn, "UPDATE tb_nilai SET nilai='$nilai' WHERE nis='$nis' AND kriteria_kode='$kodeKriteria'");
            } else {
                // JIKA BELUM ADA: Insert baru
                $nilai_id = $nis . $kodeKriteria;
                mysqli_query($conn, "INSERT INTO tb_nilai(nilai_id, nis, kriteria_kode, nilai) VALUES('$nilai_id', '$nis', '$kodeKriteria', '$nilai')");
            }
        }
    }
}

// Simpan permanen ke database
mysqli_commit($conn);

// Kembali ke halaman alternatif
header("Location: alternatifView.php?pesan=import");
exit();
?>