<?php
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin']);
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template Import');

// Header baris ke-1
$headers = ['NIS', 'Nama Siswa'];

$qKriteria = mysqli_query($conn, "SELECT * FROM ta_kriteria ORDER BY kriteria_kode ASC");
$kriteriaList = [];
while ($k = mysqli_fetch_assoc($qKriteria)) {
    $headers[] = strtoupper($k['kriteria_kode']);
    $kriteriaList[] = $k;
}

// Tulis header ke Excel
$col = 1;
foreach ($headers as $headerText) {
    $sheet->setCellValueByColumnAndRow($col, 1, $headerText);
    $col++;
}

// Bold header
$lastColLetter = Coordinate::stringFromColumnIndex(count($headers));
$sheet->getStyle("A1:{$lastColLetter}1")->getFont()->setBold(true);

// Contoh Data di baris ke-2
$sheet->setCellValue('A2', '240001');
$sheet->setCellValue('B2', 'Contoh Nama Siswa');
$col = 3;
foreach ($kriteriaList as $k) {
    $val = in_array(strtoupper($k['kriteria_kode']), ['C2', 'C5']) ? 1 : 85;
    $sheet->setCellValueByColumnAndRow($col, 2, $val);
    $col++;
}

// Auto size kolom
foreach (range(1, count($headers)) as $colIndex) {
    $colLetter = Coordinate::stringFromColumnIndex($colIndex);
    $sheet->getColumnDimension($colLetter)->setAutoSize(true);
}

// Header HTTP untuk download file .xlsx
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="template_import_alternatif.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
