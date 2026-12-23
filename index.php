<?php
include 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$halaman_allowed = ['home', 'tentang', 'kontak', '404', 'tambah', 'edit', 'show', 'hapus'];

$titles = [
    'home'    => 'Home',
    'tentang' => 'Tentang',
    'kontak'  => 'Kontak',
    '404'     => '404',
    'tambah'  => 'Tambah',
    'edit'    => 'Edit',
    'show'    => 'Show',
    'hapus'   => 'Hapus'
];

$is_valid_page = in_array($page, $halaman_allowed, true)
    && file_exists("pages/$page.php");

if (!$is_valid_page) {
    http_response_code(404);
}

$content_file = $is_valid_page
    ? "pages/$page.php"
    : "pages/404.php";

$page_title = $is_valid_page
    ? $titles[$page]
    : 'Halaman Tidak Ditemukan';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <link href="pages/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="./style.css">

</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-utama">
            <div class="container-fluid">

                <a href="index.php?page=home"
                    class="navbar-brand d-flex align-items-center gap-3">

                    <span>
                        Wesite Daftar Mahasiswa
                        <small>Website Dasar</small>
                    </span>

                </a>

                <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuNavigasi"
                    aria-controls="menuNavigasi"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse" id="menuNavigasi">

                    <ul class="navbar-nav ms-auto me-lg-5 gap-lg-2">

                        <li class="nav-item">
                            <a href="index.php?page=home"
                                class="nav-link <?= $is_valid_page && $page === 'home' ? 'active' : ''; ?>">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?page=tentang"
                                class="nav-link <?= $is_valid_page && $page === 'tentang' ? 'active' : ''; ?>">
                                Tentang
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?page=kontak"
                                class="nav-link <?= $is_valid_page && $page === 'kontak' ? 'active' : ''; ?>">
                                Kontak
                            </a>
                        </li>

                    </ul>

                </div>

            </div>
        </nav>
    </header>

    <main class="konten-utama">
        <?php include($content_file); ?>
    </main>

    <footer class="footer-utama">
        <p>
            &copy; <?= date('Y'); ?> Project UAS Thoriqul Huda.
        </p>
    </footer>

    <script src="pages/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>