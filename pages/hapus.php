<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Data mahasiswa berhasil dihapus.');
            window.location.href = '../index.php?page=home';
        </script>";
    } else {
        echo "<script>
            alert('Data mahasiswa gagal dihapus.');
            window.location.href = '../index.php?page=home';
        </script>";
    }

    mysqli_stmt_close($stmt);
} else {
    header("Location: ../index.php?page=404");
    exit;
}
?>