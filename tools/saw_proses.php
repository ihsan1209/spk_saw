<?php
include '../tools/connection.php';

// =============================
// AMBIL DATA KRITERIA
// =============================
$kriteria_arr = array();
$total_bobot = 0;

$qKriteria = $conn->query("
SELECT *
FROM ta_kriteria
ORDER BY kriteria_kode ASC
");

while($k = $qKriteria->fetch_assoc()){

    $kriteria_arr[$k['kriteria_kode']] = $k;
    $total_bobot += (float)$k['kriteria_bobot'];

}

$kriteriaRows = count($kriteria_arr);


// =============================
// AMBIL MIN MAX
// =============================
$minmax = array();

$qMinMax = $conn->query("
SELECT
kriteria_kode,
MIN(nilai) AS min_val,
MAX(nilai) AS max_val
FROM tb_nilai
GROUP BY kriteria_kode
");

while($mm = $qMinMax->fetch_assoc()){

    $minmax[$mm['kriteria_kode']] = $mm;

}


// =============================
// AMBIL DATA SISWA
// =============================
$siswa_arr = array();

$qSiswa = $conn->query("
SELECT *
FROM tb_data_siswa
ORDER BY nama_siswa ASC
");

while($s = $qSiswa->fetch_assoc()){

    $nis = $s['nis'];

    $s['nilai'] = array();

    $qNilai = $conn->query("
    SELECT
    kriteria_kode,
    nilai
    FROM tb_nilai
    WHERE nis='$nis'
    ");

    while($n = $qNilai->fetch_assoc()){

        $s['nilai'][$n['kriteria_kode']] = (float)$n['nilai'];

    }

    $siswa_arr[] = $s;

}


// =============================
// NORMALISASI
// =============================
foreach($siswa_arr as $key=>$s){

    foreach($kriteria_arr as $kode=>$k){

        $val = isset($s['nilai'][$kode])
            ? (float)$s['nilai'][$kode]
            : 0;

        $kategori = strtolower($k['kriteria_kategori']);

        $min = isset($minmax[$kode]['min_val'])
            ? (float)$minmax[$kode]['min_val']
            : 0;

        $max = isset($minmax[$kode]['max_val'])
            ? (float)$minmax[$kode]['max_val']
            : 0;

        if($kategori=="cost"){

            $hasil_normalisasi =
                ($val!=0)
                ? ($min/$val)
                : 0;

        }else{

            $hasil_normalisasi =
                ($max!=0)
                ? ($val/$max)
                : 0;

        }

        $siswa_arr[$key]['normalisasi'][$kode]
            = $hasil_normalisasi;

    }

}



// =============================
// PREFERENSI
// =============================
$ranks = array();

foreach($siswa_arr as $key=>$s){

    $hasilSum = 0;

    foreach($kriteria_arr as $kode=>$k){

        $norm = isset($s['normalisasi'][$kode])
            ? (float)$s['normalisasi'][$kode]
            : 0;

        $bobot_asli = (float)$k['kriteria_bobot'];

        $bobot_normalisasi =
            ($total_bobot>0)
            ? ($bobot_asli/$total_bobot)
            : 0;

        $preferensi =
            $norm*$bobot_normalisasi;

        $siswa_arr[$key]['preferensi'][$kode]
            = $preferensi;

        $hasilSum += $preferensi;

    }

    $siswa_arr[$key]['hasilSum']
        = $hasilSum;

    $ranks[] = array(
        "nis"=>$s['nis'],
        "nama_siswa"=>$s['nama_siswa'],
        "hasilSum"=>$hasilSum
    );

}


// ranking terbesar
usort($ranks,function($a,$b){

    return $b['hasilSum'] <=> $a['hasilSum'];

});
