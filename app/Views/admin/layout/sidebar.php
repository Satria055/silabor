<?php
// Ambil service URI untuk mendapatkan segmen URL
$uri = service('uri');
$segment2 = $uri->getSegment(2); // -> misal: 'dashboard', 'bookings', 'frontend'
$segment3 = $uri->getSegment(3); // -> misal: 'sliders', 'teams'

// Definisikan segmen mana saja yang masuk ke dalam grup dropdown
$tampilanSegments = ['frontend', 'services', 'articles'];
$dataSegments = ['labs', 'assets', 'datamaster', 'users', 'documents'];
$peminjamanSegments = ['bookings', 'reports'];
?>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin/dashboard') ?>" style="padding: 0.5rem; height: auto;">
        <img src="<?= base_url('assets/img/silaborv2.png') ?>" alt="SILABOR Logo" class="img-fluid" style="max-height: 60px; width: auto;">
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= ($segment2 == 'dashboard' || $segment2 == '') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        MANAJEMEN KONTEN
    </div>

    <li class="nav-item <?= in_array($segment2, $tampilanSegments) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTampilan"
            aria-expanded="true" aria-controls="collapseTampilan">
            <i class="fas fa-fw fa-desktop"></i>
            <span>Tampilan Depan</span>
        </a>
        <div id="collapseTampilan" class="collapse <?= in_array($segment2, $tampilanSegments) ? 'show' : '' ?>" aria-labelledby="headingTampilan" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manajemen Konten:</h6>
                <a class="collapse-item <?= ($segment3 == 'sliders') ? 'active' : '' ?>" href="<?= site_url('admin/frontend/sliders') ?>">Hero Section</a>
                <a class="collapse-item <?= ($segment2 == 'services') ? 'active' : '' ?>" href="<?= site_url('admin/services') ?>">Layanan</a>
                <a class="collapse-item <?= ($segment3 == 'settings') ? 'active' : '' ?>" href="<?= site_url('admin/frontend/settings') ?>">Konten Teks</a>
                <a class="collapse-item <?= ($segment2 == 'articles') ? 'active' : '' ?>" href="<?= site_url('admin/articles') ?>">Artikel</a>
                <a class="collapse-item <?= ($segment3 == 'galleries') ? 'active' : '' ?>" href="<?= site_url('admin/frontend/galleries') ?>">Galeri</a>
                <a class="collapse-item <?= ($segment3 == 'teams') ? 'active' : '' ?>" href="<?= site_url('admin/frontend/teams') ?>">Tim</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        MANAJEMEN DATA
    </div>

    <li class="nav-item <?= in_array($segment2, $dataSegments) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseData"
            aria-expanded="true" aria-controls="collapseData">
            <i class="fas fa-fw fa-database"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseData" class="collapse <?= in_array($segment2, $dataSegments) ? 'show' : '' ?>" aria-labelledby="headingData" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= ($segment2 == 'labs') ? 'active' : '' ?>" href="<?= site_url('admin/labs') ?>">Data Laboratorium</a>
                <a class="collapse-item <?= ($segment2 == 'assets') ? 'active' : '' ?>" href="<?= site_url('admin/assets') ?>">Data Aset</a>
                <a class="collapse-item <?= ($segment3 == 'jam-pelajaran') ? 'active' : '' ?>" href="<?= site_url('admin/datamaster/jam-pelajaran') ?>">Data Jam Pelajaran</a>
                <a class="collapse-item <?= ($segment2 == 'users') ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>">Data Pengguna</a>
                <a class="collapse-item <?= ($segment2 == 'documents') ? 'active' : '' ?>" href="<?= site_url('admin/documents') ?>">Manajemen Unduhan</a>
            </div>
        </div>
    </li>

    <li class="nav-item <?= in_array($segment2, $peminjamanSegments) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePeminjaman"
            aria-expanded="true" aria-controls="collapsePeminjaman">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Peminjaman</span>
        </a>
        <div id="collapsePeminjaman" class="collapse <?= in_array($segment2, $peminjamanSegments) ? 'show' : '' ?>" aria-labelledby="headingPeminjaman" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= ($segment2 == 'bookings') ? 'active' : '' ?>" href="<?= site_url('admin/bookings') ?>">Manajemen Peminjaman</a>
                <a class="collapse-item <?= ($segment2 == 'reports') ? 'active' : '' ?>" href="<?= site_url('admin/reports') ?>">Laporan</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>