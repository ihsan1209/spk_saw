<?php
// koneksi
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin', 'kepala_sekolah', 'guru']);
// header
include '../blade/header.php';
// Panggil sidebar di luar struktur card/konten utama
include '../blade/nav.php'; 
?>

<style>
    body {
        background-color: #f4f7f6;
    }

    .main-content {
        margin-left: 260px;
        padding: 22px;
        min-height: 100vh;
        transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.85rem;
    }

    /* Sinkronisasi saat sidebar ditutup*/
    .main-content.collapsed {
        margin-left: 80px;
    }

    .main-content h4 {
        font-size: 1.25rem !important; 
    }

    .main-content p.text-muted {
        font-size: 0.8rem !important;
    }

    .card {
        border-radius: 10px;
    }
    
    .main-content .card-body {
        padding: 20px !important;
    }

    .main-content h5.text-primary {
        font-size: 1.05rem !important;
    }

    .main-content .btn:not(.btn-sm) {
        font-size: 0.8rem !important;
        padding: 6px 14px !important;
        border-radius: 8px !important;
    }

    .main-content .btn-sm {
        font-size: 0.75rem !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
    }

    .main-content .form-control,
    .main-content .input-group .btn {
        font-size: 0.8rem !important;
        padding: 6px 12px !important;
    }

    .dataTables_filter {
        margin-bottom: 15px;
        font-size: 0.8rem;
    }

    .dataTables_filter input {
        border-radius: 8px !important;
        margin-left: 8px !important;
        font-size: 0.8rem !important;
        padding: 4px 10px !important;
    }

    .dataTables_length {
        margin-bottom: 15px;
        font-size: 0.8rem;
    }

    .dataTables_length select {
        font-size: 0.8rem !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
    }

    .dataTables_info,
    .dataTables_paginate {
        margin-top: 10px;
        font-size: 0.78rem;
    }

    .main-content table th {
        font-size: 0.82rem !important;
        padding: 10px 8px !important;
        font-weight: 600 !important;
    }

    .main-content table td {
        font-size: 0.8rem !important;
        padding: 8px 6px !important;
    }

    /* Sizing Checkbox */
    #checkAll, .checkItem {
        display: block;
        margin: auto;
        transform: scale(0.9);
    }

    table td:first-child,
    table th:first-child {
        width: 40px;
        text-align: center;
    }

    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
        .main-content.collapsed {
            margin-left: 0;
        }
    }

    #tabelSiswa th:first-child::before,
    #tabelSiswa th:first-child::after {
        display: none !important;
    }

    table.dataTable thead th.sorting_disabled:before,
    table.dataTable thead th.sorting_disabled:after {
        display: none !important;
    }
</style>

<div class="main-content">

    <div class="mb-4">
        <h4 class="fw-bold text-uppercase mb-1" style="color: #2c3e50;">SPK Pemilihan Siswa Terbaik</h4>
        <p class="text-muted">Metode Simple Additive Weighting (SAW) - MTs Al-Muhajirin</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <?php
            $pesan = [
                "berhasil" => [
                    "success",
                    "Data siswa berhasil ditambahkan."
                ],
                "update" => [
                    "warning",
                    "Data siswa berhasil diperbarui."
                ],
                "hapus" => [
                    "danger",
                    "Data siswa berhasil dihapus."
                ],
                "import" => [
                    "success",
                    "Import data Excel berhasil."
                ],
                "gagal" => [
                    "danger",
                    "Import data Excel gagal."
                ],
                "belum_ada_kriteria" => [
                    "warning",
                    "Silakan tambahkan data kriteria terlebih dahulu."
                ],
                "nis_sudah_ada" => [
                    "danger",
                    "NIS sudah terdaftar."
                ],
                "nilai_kosong" => [
                    "danger",
                    "Semua nilai kriteria wajib diisi."
                ],
                "nilai_tidak_valid" => [
                    "danger",
                    "Nilai yang dimasukkan tidak sesuai dengan rentang yang diperbolehkan."
                ]
            ];
            if(isset($_GET['pesan']) && isset($pesan[$_GET['pesan']])){
                $alert = $pesan[$_GET['pesan']];
            ?>
            <div class="alert alert-<?= $alert[0] ?> alert-dismissible fade show shadow-sm"
                id="alertImport">
                <i class="bi bi-info-circle-fill me-2"></i>
                <?= $alert[1] ?>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
            <?php } ?>

        <div class="row mb-4 border-bottom pb-3">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-primary mb-0">
                    Data Alternatif
                </h5>
                <?php if($_SESSION['role'] === 'admin'): ?>
                <div>
                    <button type="button"
                            class="btn btn-primary shadow-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalAdd">
                        Tambah Data
                    </button>

                    <button type="submit"
                            form="formDelete"
                            class="btn btn-danger">
                        Hapus Terpilih
                    </button>
                </div>
                <?php endif; ?>
            </div>
        <?php if($_SESSION['role'] === 'admin'): ?>
        <div class="row mb-3 align-items-center">
            <div class="col-md-8 d-flex gap-2">
                <form action="import.php"
                    method="post"
                    enctype="multipart/form-data"
                    class="input-group">

                    <input type="file"
                        name="file_excel"
                        accept=".xlsx,.xls"
                        class="form-control"
                        required>

                    <button type="submit"
                            class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                    </button>
                </form>
                <a href="downloadTemplate.php" class="btn btn-outline-success d-flex align-items-center text-nowrap">
                    <i class="bi bi-download me-1"></i> Download Template
                </a>
            </div>
        </div>
        <?php endif; ?>

            <form action="hapusterpilih.php"
                method="POST"
                id="formDelete">
            <div class="table-responsive">
                <table id="tabelSiswa"
                    class="table table-hover table-bordered align-middle text-center mb-0">
                    <?php
                    $kriteria = mysqli_query(
                        $conn,
                        "SELECT *
                        FROM ta_kriteria
                        ORDER BY kriteria_kode ASC"
                    );
                    ?>
                    <thead class="table-light">
                        <tr>
                            <?php if($_SESSION['role'] === 'admin'): ?>
                            <th width="40">
                                <input type="checkbox" id="checkAll">
                            </th>
                            <?php endif; ?>
                            <th class="text-center align-middle">NIS</th>
                            <th class="text-start ps-3">Nama Siswa</th>

                            <?php
                            while($k = mysqli_fetch_assoc($kriteria)){
                            ?>

                            <th class="text-center align-middle"><?= $k['kriteria_nama']; ?> (<?= $k['kriteria_kode']; ?>)</th>

                            <?php } ?>

                            <th class="text-center align-middle">Terakhir Diubah</th>
                            <?php if($_SESSION['role'] !== 'kepala_sekolah'): ?>
                            <th class="text-center align-middle">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <?php

$jmlKriteria = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM ta_kriteria")
);

$colspan = $jmlKriteria + 5;

?>

<tbody>
    <?php
    $data = $conn->query("
        SELECT *
        FROM tb_data_siswa
        ORDER BY nama_siswa ASC
    ");

    if(!$data){
        die("Error Query : " . $conn->error);
    }

    if($data->num_rows > 0){
        while($row = $data->fetch_assoc()){
            $updatedAt = !empty($row['updated_at']) ? date('d/m/Y H:i', strtotime($row['updated_at'])) : '-';
    ?>
    <tr>
        <?php if($_SESSION['role'] === 'admin'): ?>
        <td>
            <input type="checkbox" name="nis[]" value="<?= $row['nis'] ?>" class="checkItem">
        </td>
        <?php endif; ?>
        <td><?= $row['nis']; ?></td>
        <td class="text-start ps-3"><?= $row['nama_siswa']; ?></td>

        <?php
        // Mengambil nilai kriteria dinamis
        $kriteria2 = mysqli_query($conn, "SELECT * FROM ta_kriteria ORDER BY kriteria_kode ASC");
        while($k = mysqli_fetch_assoc($kriteria2)){
            $nilai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nilai FROM tb_nilai WHERE nis='".$row['nis']."' AND kriteria_kode='".$k['kriteria_kode']."'"));
        ?>
            <td>
                <?= isset($nilai['nilai']) ? (float)$nilai['nilai'] : 0 ?>
            </td>
        <?php } ?>

        <td>
            <small class="text-muted"><i class="bi bi-clock me-1"></i><?= $updatedAt ?></small>
        </td>

        <?php if($_SESSION['role'] !== 'kepala_sekolah'): ?>
        <td>
            <a href="#" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['nis'] ?>">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="alternatifDelete.php?nis=<?= $row['nis'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="bi bi-trash"></i> Hapus
            </a>
            <?php endif; ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php
        } // Tutup while
    } // Tutup if
    ?>
</tbody>
</table>
</div>
</form>
<?php

$dataEdit = $conn->query("SELECT * FROM tb_data_siswa");

while($edit = $dataEdit->fetch_assoc()){

?>

<div class="modal fade"
     id="modalEdit<?= $edit['nis'] ?>"
     tabindex="-1">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    Edit Data Siswa
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form method="post"
                      action="alternatifEdit.php">

                    <input type="hidden"
                        name="nis_lama"
                        value="<?= $edit['nis'] ?>">

                    <input type="hidden"
                        name="nama_lama"
                        value="<?= $edit['nama_siswa'] ?>">

                    <div class="mb-3">
                        <label>NIS</label>
                        <input type="text"
                            class="form-control"
                            name="nis"
                            value="<?= $edit['nis'] ?>"
                            <?= ($_SESSION['role'] === 'guru') ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text"
                            class="form-control"
                            name="nama_siswa"
                            value="<?= $edit['nama_siswa'] ?>"
                            <?= ($_SESSION['role'] === 'guru') ? 'readonly' : 'required' ?>>
                    </div>
<?php

$kriteria = mysqli_query(
    $conn,
    "SELECT * FROM ta_kriteria
     ORDER BY kriteria_kode"
);

while($k = mysqli_fetch_assoc($kriteria)){

    $nilai = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT nilai
             FROM tb_nilai
             WHERE nis='".$edit['nis']."'
             AND kriteria_kode='".$k['kriteria_kode']."'"
        )
    );

?>

<div class="mb-3">
    <label><?= $k['kriteria_nama']; ?></label>

    <?php
    $min = 0;
    $max = in_array($k['kriteria_kode'], ['C2','C5']) ? 1 : 100;
    ?>

    <input
        type="number"
        step="0.01"
        min="<?= $min ?>"
        max="<?= $max ?>"
        class="form-control"
        name="nilai[<?= $k['kriteria_kode']; ?>]"
        value="<?= isset($nilai['nilai']) ? $nilai['nilai'] : '' ?>"
        required>
    </div>

<?php } ?>

                    <div class="text-end">
                        <button type="submit"
                                name="update"
                                class="btn btn-warning">
                            Update
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
</div>
        </div>
    </div>

<?php } ?>

<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Data Siswa</h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form method="post" action="alternatifAdd.php">

                    <div class="mb-3">
                        <label class="form-label">NIS</label>
                        <input
                            type="text"
                            class="form-control"
                            name="nis"
                            placeholder="Masukkan NIS siswa"
                            required>

                        <small class="text-muted">
                            Contoh: 240001
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input
                            type="text"
                            class="form-control"
                            name="nama_siswa"
                            placeholder="Masukkan nama siswa"
                            required>

                        <small class="text-muted">
                            Masukkan nama lengkap siswa.
                        </small>
                    </div>

                    <?php

                    $kriteriaTambah = mysqli_query(
                        $conn,
                        "SELECT *
                        FROM ta_kriteria
                        ORDER BY kriteria_kode ASC"
                    );

                    while($k = mysqli_fetch_assoc($kriteriaTambah)){

                    ?>

                    <div class="mb-3">

                        <label class="form-label">
                            <?= $k['kriteria_nama']; ?>
                            (<?= $k['kriteria_kode']; ?>)
                        </label>

                        <?php
                        $min = in_array($k['kriteria_kode'], ['C2','C5']) ? 0 : 0;
                        $max = in_array($k['kriteria_kode'], ['C2','C5']) ? 1 : 100;
                        ?>

                        <input
                            type="number"
                            step="0.01"
                            min="<?= $min ?>"
                            max="<?= $max ?>"
                            class="form-control"
                            name="nilai[<?= $k['kriteria_kode']; ?>]"
                            placeholder="Masukkan nilai"
                            required>

                        <small class="text-muted">
                        <?php
                        if(in_array($k['kriteria_kode'], ['C2','C5'])){
                            echo "Masukkan nilai antara 0 sampai 1.";
                        }else{
                            echo "Masukkan nilai antara 0 sampai 100.";
                        }
                        ?>
                        </small>

                    </div>

                    <?php } ?>

                    <div class="text-end">
                        <button type="submit"
                                name="save"
                                class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
<script>

$(document).ready(function(){

    var table = $('#tabelSiswa').DataTable({

        pageLength:10,

        responsive:true,

        ordering:false,

        language:{
            search:"🔍 Cari Data :",
            lengthMenu:"Tampilkan _MENU_ data",
            info:"Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty:"Belum ada data",
            zeroRecords:"Data tidak ditemukan",
            emptyTable: "Belum ada data siswa",
            paginate:{
                previous:"←",
                next:"→"
            }
        }

    });

    // Event ketika Checkbox "Check All" dicentang
    $("#checkAll").on("change", function () {
        var checked = this.checked;
        // Menggunakan API table.$ agar mencentang semua checkbox di SELURUH HALAMAN DataTables
        table.$(".checkItem").prop("checked", checked);
    });

    // Sinkronisasi status "Check All" saat satu per satu diubah
    $(document).on("change", ".checkItem", function () {
        $("#checkAll").prop(
            "checked",
            table.$(".checkItem:checked").length === table.$(".checkItem").length
        );
    });

    $('#formDelete').on('submit', function(e) {
        var form = this;

        // Ambil semua .checkItem yang dicentang di semua halaman DataTables
        var checkedCheckboxes = table.$('.checkItem:checked');

        // Validasi: Jika user belum memilih satu pun data siswa
        if (checkedCheckboxes.length === 0) {
            alert('Silakan pilih minimal satu data siswa untuk dihapus!');
            e.preventDefault();
            return false;
        }

        // Konfirmasi penghapusan data
        if (!confirm('Apakah Anda yakin ingin menghapus ' + checkedCheckboxes.length + ' data siswa terpilih?')) {
            e.preventDefault();
            return false;
        }

        // Cari checkbox yang tidak sedang aktif di DOM saat ini (halaman non-aktif)
        // lalu ubah menjadi hidden input agar nilainya ikut terkirim ke server PHP
        checkedCheckboxes.each(function() {
            if (!$.contains(document, this)) {
                $(form).append(
                    $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', 'nis[]')
                        .val($(this).val())
                );
            }
        });
    });

});

</script>
<?php include '../blade/footer.php' ?>