
<?php

/** @var mysqli $koneksi */
include '../koneksi.php';
if (isset($_POST['simpan'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $prodi_id = (int) $_POST['prodi_id'];
    $alamat = $_POST['alamat'];
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO mahasiswa (nama_lengkap, prodi_id, alamat)
        VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $nama_lengkap,
        $prodi_id,
        $alamat
    );
    $query = mysqli_stmt_execute($stmt);

    if ($query) {
        echo "<script>
        alert('Data mahasiswa berhasil ditambahkan.');
        window.location.href='../index.php?page=home';
        </script>";
    } else {
        echo "<script>
        alert('Gagal menambahkan data mahasiswa');
        window.location.href='../index.php?page=home';
        </script>";
    }
    mysqli_stmt_close($stmt);
}
?>



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../style.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">Tambah Data Mahasiswa</h3>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            id="nama_lengkap"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="prodi_id" class="form-label">Program Studi</label>
                        <select name="prodi_id" id="prodi_id" class="form-control" required>
                            <option value="">Pilih Program Studi</option>
                            <?php
                            $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                            while ($data = mysqli_fetch_assoc($prodi)) {
                                echo "<option value='" . $data['id'] . "'>";
                                echo htmlspecialchars($data['prodi']);
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input
                            type="text"
                            name="alamat"
                            id="alamat"
                            class="form-control"
                            placeholder="Masukkan alamat"
                            required>
                    </div>
                    <button type="submit" name="simpan"
                        class="btn btn-simpan rounded-3">
                        Simpan
                    </button>

                    <a href="../index.php?page=home" class="btn btn-kembali">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
