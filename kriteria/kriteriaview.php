<?php
// koneksi
include '../tools/connection.php';
require_once '../tools/auth.php';
checkRole(['admin', 'kepala_sekolah']);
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
        transition: all .3s ease;
        font-size: 0.85rem;
    }

    .main-content.full {
        margin-left: 0;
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
    .main-content .form-select {
        font-size: 0.8rem !important;
        padding: 6px 12px !important;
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
    .main-content .badge {
        font-size: 0.72rem !important;
        padding: 4px 10px !important;
    }

    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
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
            if(isset($_GET['pesan'])){
                if($_GET['pesan']=="tambah"){
            ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Data kriteria berhasil ditambahkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php
                }
                elseif($_GET['pesan']=="update"){
            ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Data kriteria berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php
                }
                elseif($_GET['pesan']=="hapus"){
            ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong> Data kriteria berhasil dihapus.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php
                }
            }
            ?>

            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h5 class="fw-bold mb-0 text-primary">Data Kriteria Pokok</h5>
                <?php if($_SESSION['role'] === 'admin'): ?>
                <button type="button" class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalAdd">
                    + Tambah Kriteria
                </button>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table id="tabelKriteria"
                    class="table table-hover table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="py-3">No</th>
                            <th width="10%" class="py-3">Kode Kriteria</th>
                            <th class="py-3 text-start px-4">Nama Kriteria</th>
                            <th width="12%" class="py-3">Kategori</th>
                            <th width="12%" class="py-3">Ket. Bobot</th>
                            <th width="8%" class="py-3">Bobot</th>
                            <th width="15%" class="py-3">Terakhir Diubah</th>
                            <?php if($_SESSION['role'] === 'admin'): ?>
                            <th width="15%" class="py-3">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Hitung total nilai bobot semua kriteria untuk proses normalisasi
                        $sum_data = $conn->query("SELECT SUM(kriteria_bobot) as total_bobot FROM ta_kriteria");
                        $sum_row = $sum_data->fetch_assoc();
                        $total_bobot = $sum_row['total_bobot'] ? $sum_row['total_bobot'] : 0;

                        $data = $conn->query("
                            SELECT *
                            FROM ta_kriteria
                            ORDER BY kriteria_kode ASC
                        ");

                        $jumlah = $data->num_rows;

                        $no = 1;

                        while ($kriteria = $data->fetch_assoc()) {
                            
                            // Konversi nilai angka ke keterangan teks
                            $nilai = $kriteria['kriteria_bobot'];
                            if ($nilai == 3) {
                                $ket_bobot = "Sangat Penting";
                                $badge_color = "bg-success";
                            } elseif ($nilai == 2) {
                                $ket_bobot = "Penting";
                                $badge_color = "bg-primary";
                            } elseif ($nilai == 1) {
                                $ket_bobot = "Cukup Penting";
                                $badge_color = "bg-warning text-dark";
                            } else {
                                $ket_bobot = "Tidak Diketahui";
                                $badge_color = "bg-secondary";
                            }

                            // Kalkulasi normalisasi bobot
                            $bobot_hitung = ($total_bobot > 0) ? ($nilai / $total_bobot) : 0;
                            // Membatasi desimal agar rapi (misal 2 atau 3 angka di belakang koma)
                            $bobot_tampil = round($bobot_hitung, 3);

                            $updatedAt = !empty($kriteria['updated_at']) ? date('d/m/Y H:i', strtotime($kriteria['updated_at'])) : '-';
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><span class="badge bg-secondary px-3 py-2 rounded-pill"><?= $kriteria['kriteria_kode'] ?></span></td>
                                <td class="text-start px-4 fw-semibold text-dark"><?= $kriteria['kriteria_nama'] ?></td>
                                <td>
                                    <?php if(strtolower($kriteria['kriteria_kategori']) == 'benefit') { ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-25 rounded-pill">Benefit</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 border border-danger border-opacity-25 rounded-pill">Cost</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <span class="badge <?= $badge_color ?> px-3 py-2 rounded-pill"><?= $ket_bobot ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill"><?= $bobot_tampil ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i><?= $updatedAt ?></small>
                                </td>
                                <?php if($_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-sm btn-warning shadow-sm px-3 text-white" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $kriteria['kriteria_kode'] ?>">Edit</a> 
                                        <a href="kriteriaDelete.php?kode=<?= $kriteria['kriteria_kode']; ?>" class="btn btn-sm btn-danger shadow-sm px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus data kriteria ini?')">Delete</a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php } ?>
                        <?php if($jumlah == 0){ ?>
                        <tr>
                            <td colspan="<?= ($_SESSION['role'] === 'admin') ? '8' : '7' ?>" class="text-center text-muted py-4">
                                Belum ada data kriteria yang ditambahkan.
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold" id="modalAddLabel">Tambah Data Kriteria</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" action="kriteriaadd.php">
                    <div class="mb-3">
                        <label for="kriKode" class="form-label fw-semibold text-secondary">Kode Kriteria</label>
                        <?php
                        $data = $conn->query("
                            SELECT kriteria_kode
                            FROM ta_kriteria
                            ORDER BY kriteria_kode DESC
                            LIMIT 1
                        ");

                        if($data->num_rows==0){
                            $kodeBaru = "C1";
                        }else{
                            $row = mysqli_fetch_assoc($data);
                            $nomor = (int) str_replace('C', '', $row['kriteria_kode']);
                            $kodeBaru = "C".($nomor + 1);
                        }
                        ?>

                        <input type="text"
                            class="form-control bg-light fw-bold"
                            id="kriKode"
                            name="kriKode"
                            value="<?= $kodeBaru; ?>"
                            readonly
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="kriNama" class="form-label fw-semibold text-secondary">Nama Kriteria</label>
                        <input type="text" class="form-control" id="kriNama" name="kriNama" placeholder="Contoh: Nilai Raport" required>
                    </div>
                    <div class="mb-3">
                        <label for="kriKategori" class="form-label fw-semibold text-secondary">Kategori</label>
                        <select class="form-select" name="kriKategori" required>
                            <option value="" selected disabled>Pilih Kategori...</option>
                            <option value="benefit">Benefit (Semakin besar semakin baik)</option>
                            <option value="cost">Cost (Semakin kecil semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="kriBobot" class="form-label fw-semibold text-secondary">Bobot Kriteria</label>
                        <select class="form-select" name="kriBobot" required>
                            <option value="" selected disabled>Pilih Keterangan Bobot...</option>
                            <option value="3">Sangat Penting (3)</option>
                            <option value="2">Penting (2)</option>
                            <option value="1">Cukup Penting (1)</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" name="save">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$data = $conn->query("SELECT * FROM ta_kriteria ORDER BY kriteria_kode");
if($data){
while($kriteria = $data->fetch_assoc()){
?>
    <div class="modal fade" id="modalEdit<?= $kriteria['kriteria_kode'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $kriteria['kriteria_kode'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning border-0">
                    <h5 class="modal-title fw-bold text-dark" id="modalEditLabel<?= $kriteria['kriteria_kode'] ?>">Edit Data Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="post" action="kriteriaEdit.php">
                        <input type="hidden" name="kriKodeLama" value="<?= $kriteria['kriteria_kode'] ?>">
                        <div class="mb-3">
                            <label for="kriKode" class="form-label fw-semibold text-secondary">Kode Kriteria</label>
                            <input type="text" class="form-control bg-light fw-bold" id="kriKode" name="kriKode" value="<?= $kriteria['kriteria_kode'] ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="kriNama" class="form-label fw-semibold text-secondary">Nama Kriteria</label>
                            <input type="text" class="form-control" id="kriNama" name="kriNama" value="<?= $kriteria['kriteria_nama'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="kriKategori" class="form-label fw-semibold text-secondary">Kategori</label>
                            <select class="form-select" name="kriKategori" required>
                                <option value="benefit" <?= (strtolower($kriteria['kriteria_kategori']) == 'benefit') ? 'selected' : ''; ?>>Benefit</option>
                                <option value="cost" <?= (strtolower($kriteria['kriteria_kategori']) == 'cost') ? 'selected' : ''; ?>>Cost</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="kriBobot" class="form-label fw-semibold text-secondary">Bobot Kriteria</label>
                            <select class="form-select" name="kriBobot" required>
                                <option value="3" <?= ($kriteria['kriteria_bobot'] == 3) ? 'selected' : ''; ?>>Sangat Penting (3)</option>
                                <option value="2" <?= ($kriteria['kriteria_bobot'] == 2) ? 'selected' : ''; ?>>Penting (2)</option>
                                <option value="1" <?= ($kriteria['kriteria_bobot'] == 1) ? 'selected' : ''; ?>>Cukup Penting (1)</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark" name="update">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}
}
?>

<script>
setTimeout(function(){
    let alert=document.querySelector(".alert");
    if(alert){
        alert.style.display="none";
    }
},3000);
</script>
<?php include '../blade/footer.php' ?>