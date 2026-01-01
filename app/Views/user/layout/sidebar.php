<?php
// Ambil service URI untuk mendapatkan segmen URL
$uri = service('uri');
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Lab Booking</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= ($uri->getSegment(1) == 'dashboard' || $uri->getSegment(1) == '') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Menu
    </div>

    <li class="nav-item <?= ($uri->getSegment(1) == 'booking') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('booking/new') ?>">
            <i class="fas fa-fw fa-calendar-plus"></i>
            <span>Buat Peminjaman Baru</span></a>
    </li>

    <li class="nav-item <?= ($uri->getSegment(1) == 'profile') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= site_url('profile') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>