
<?php
$judul = "Kontak Saya";
$email = "hud*******@gmail.com";
$telepon = "089*******";
$alamat = "Indonesia";
?>

<div class="text-center container py-5">

    <div class="info-header">
        <span class="info-label">INFORMASI</span>
        <h2><?= $judul; ?></h2>
        <p>Berikut informasi kontak saya.</p>
    </div>

    <div class="card shadow-sm border-0 mx-auto profil-card">

        <div class="card-body p-5">

            <h4 class="fw-bold profil-nama mb-4">
                Informasi Kontak
            </h4>

            <div class="kontak-item">
                <div>
                    <span>Nomor Telepon</span>
                    <strong><?= $telepon; ?></strong>
                </div>
            </div>

            <div class="kontak-item">
                <div>
                    <span>Email</span>
                    <strong><?= $email; ?></strong>
                </div>
            </div>

            <div class="kontak-item">
                <div>
                    <span>Alamat</span>
                    <strong><?= $alamat; ?></strong>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="index.php?page=home" class="btn btn-kembali">
                    Kembali ke Home
                </a>
            </div>

        </div>
    </div>

</div>
