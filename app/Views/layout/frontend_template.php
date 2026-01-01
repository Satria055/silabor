<?php $uri = service('uri'); // 1. Menyiapkan URI Service untuk mendeteksi URL ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'Sistem Informasi Laboratorium' ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.ico?v=2') ?>">

    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/frontend.css') ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet" />
    
    <?= $this->renderSection('styles') ?>

</head>
<body id="page-top">
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light topbar mb-4 static-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold d-flex align-items-center" href="<?= site_url('/') ?>">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" style="height: 35px; margin-right: 10px;">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item <?= ($uri->getSegment(1) == '') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'berita') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/berita') ?>">Informasi</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'tata-tertib') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/tata-tertib') ?>">Tata Tertib</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'galeri') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/galeri') ?>">Galeri</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'tim') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/tim') ?>">Tim</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'jadwal') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/jadwal') ?>">Jadwal Pemakaian</a>
                    </li>
                    <li class="nav-item <?= ($uri->getSegment(1) == 'unduh') ? 'active' : '' ?>">
                        <a class="nav-link" href="<?= site_url('/unduh') ?>">Unduh</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm mr-1">Login</a>
                    <a href="<?= site_url('register') ?>" class="btn btn-success btn-sm">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="footer mt-5 shadow">
        <div class="container">
            <div class="copyright text-center my-auto">
                <span>&copy; satrify.com SILABOR MIHA <?= date('Y') ?></span>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>