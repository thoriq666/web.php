
<?php
include 'koneksi.php';
/** @var mysqli $koneksi */
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    echo "ID mahasiswa tidak valid.";
    return;
}
?>
<?php
$query = "SELECT
            mahasiswa.id,
            mahasiswa.nama_lengkap,
            mahasiswa.alamat,
            prodi.prodi
          FROM mahasiswa
          LEFT JOIN prodi
            ON mahasiswa.prodi_id = prodi.id
          WHERE mahasiswa.id = ?";
$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    die("Query gagal dijalankan: " . mysqli_stmt_error($stmt));
}
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    die("Gagal mengambil hasil query.");
}
$mahasiswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if (!$mahasiswa) {
    echo "Data mahasiswa tidak ditemukan.";
    return;
}

?>
<section class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    Detail Mahasiswa
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-secondary">Nama Lengkap</span>
                        <span class="fw-semibold">
                            <?= htmlspecialchars($mahasiswa['nama_lengkap'] ?? '-'); ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-secondary">Program Studi</span>
                        <span class="fw-semibold">
                            <?= htmlspecialchars($mahasiswa['prodi'] ?? '-'); ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-secondary">Alamat</span>
                        <span class="fw-semibold">
                            <?= htmlspecialchars($mahasiswa['alamat'] ?? '-'); ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="index.php?page=home" class="btn btn-success">
            Kembali
        </a>
    </div>
</section>
