
<?php
include 'koneksi.php';
if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $prodi_id = $_POST['prodi_id'];
    $query = mysqli_query($koneksi, "UPDATE mahasiswa SET nama_lengkap='$nama_lengkap', prodi_id='$prodi_id', alamat='$alamat' WHERE id='$id'");
    if ($query) {
        echo "<script>
        alert('Data mahasiswa berhasil diubah.');
        window.location.href='index.php';
        </script>";
    } else {
        echo "<script>
        alert('Gagal mengubah data mahasiswa')</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">Edit Data Mahasiswa</h3>
                <?php
                if (isset($_GET['id'])) {
                    $id = $_GET['id'];
                    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
                    $data = mysqli_fetch_assoc($query);
                ?>
                    <form action="" method="POST">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                id="nama_lengkap"
                                class="form-control"
                                value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="prodi_id" class="form-label">Program Studi</label>
                            <select name="prodi_id" id="prodi_id" class="form-control" required>
                                <?php
                                $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                                while ($row = mysqli_fetch_assoc($prodi)) {
                                    $selected = ($row['id'] == $data['prodi_id']) ? 'selected' : '';
                                    echo "<option value='" . $row['id'] . "' $selected>";
                                    echo htmlspecialchars($row['prodi']);
                                    echo "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea
                                name="alamat"
                                id="alamat"
                                class="form-control"
                                required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                        </div>
                        <button type="submit" name="simpan"
                            class="btn btn-simpan rounded-3">
                            Simpan Perubahan
                        </button>

                        <a href="index.php?page=home" class="btn btn-kembali">
                            Kembali
                        </a>
                    </form>
                <?php
                } else {
                    echo "<script>
                alert('ID mahasiswa tidak ditemukan.');
                window.location.href='index.php';
                </script>";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>
