
<?php

/** @var mysqli $koneksi */
$title = "SELAMAT DATANG DI HALAMAN UTAMA";
?>

<section class="home-hero mb-4">
    <div class="hero-content">
        <div class="hero-label">WEBSITE DAFTAR MAHASISWA</div>

        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>

        <p class="hero-subtitle">
            Website ini dibuat untuk pengumpulan tugas UAS Pemrograman web & praktikum
        </p>

        <p class="hero-tambahan">yang di Ampu Oleh Bapak Rofiudin, M.Kom</p>

        <a href="pages/tambah.php" class="btn btn-tambah-mahasiswa">
            <span class="me-2">+</span>
            Tambah Data Mahasiswa
        </a>
    </div>
</section>

<section class="daftar-mahasiswa">

    <div class="judul-daftar">
        <div class="judul-icon"></div>
        <h2>Daftar Mahasiswa</h2>
        <div class="judul-garis"></div>
    </div>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

    if (!$query) {
        die("Query database gagal: " . mysqli_error($koneksi));
    }
    ?>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle tabel-mahasiswa mb-0">

            <thead>
                <tr>
                    <th>Nama Depan</th>
                    <th>Nama Belakang</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($query)) {
                    $id = (int) $row['id'];

                    $nama_lengkap = trim($row['nama_lengkap'] ?? '');
                    $nama = preg_split(
                        '/\s+/',
                        $nama_lengkap,
                        2,
                        PREG_SPLIT_NO_EMPTY
                    );

                    $nama_depan = $nama[0] ?? '-';
                    $nama_belakang = $nama[1] ?? '';
                ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($nama_depan, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($nama_belakang, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td class="text-center">
                            <div class="aksi-tombol">

                                <a href="index.php?page=show&id=<?= $id; ?>"
                                    class="btn btn-show">
                                    Show
                                </a>

                                <a href="index.php?page=edit&id=<?= $id; ?>"
                                    class="btn btn-edit">
                                    Edit
                                </a>

                                <a href="pages/hapus.php?id=<?= $id; ?>"
                                    class="btn btn-hapus"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>

                            </div>
                        </td>
                    </tr>

                <?php
                }
                ?>
            </tbody>

        </table>
    </div>
</section>