<?php
$nama = "Thoriqul Huda";
$jurusan = "Teknik Informatika";
$semester = "Semester 3";
?>

<div class="text-center container py-5">

    <div class="info-header">
        <span class="info-label">PROFIL MAHASISWA</span>
        <h2>Tentang Saya</h2>
        <p>Mengenal lebih dekat tentang diri saya.</p>
    </div>

    <div class="card shadow-sm border-0 mx-auto profil-card">
        <div class="card-body text-center p-5">

            <div class="profil-avatar mx-auto mb-4">
                <h2 class="fw-bold mb-0">TH</h2>
            </div>

            <h3 class="fw-bold profil-nama">
                <?= $nama; ?>
            </h3>

            <p class="profil-jurusan fw-semibold">
                <?= $jurusan; ?>
            </p>

            <hr>

            <p>
                Perkenalkan, saya seorang mahasiswa <?= $jurusan; ?>.
                Saat ini saya sedang menempuh pendidikan di <?= $semester; ?>.
            </p>

            <p class="text-secondary">
                Saya sedang mencoba membuat website menggunakan
                bahasa pemrograman PHP dan styling menggunakan Bootstrap.
            </p>

            <a href="index.php?page=home" class="btn btn-kembali mt-3">
                Kembali ke Home
            </a>

        </div>
    </div>

</div>