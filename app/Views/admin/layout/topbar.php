<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
    <ul class="navbar-nav ml-auto">
        
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <?php if ($pending_bookings_count > 0): ?>
                    <span class="badge badge-danger badge-counter"><?= $pending_bookings_count ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">
                    Pemberitahuan Peminjaman Masuk
                </h6>
                <?php if (empty($recent_pending_bookings)): ?>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="text-center w-100">Tidak ada pemberitahuan baru.</div>
                    </a>
                <?php else: ?>
                    <?php foreach($recent_pending_bookings as $notif): ?>
                    
                    <a class="dropdown-item d-flex align-items-center" href="<?= site_url('admin/bookings?status=pending') ?>">
                        <div class="mr-3"><div class="icon-circle bg-primary"><i class="fas fa-file-alt text-white"></i></div></div>
                        <div>
                            <div class="small text-gray-500"><?= date('d M Y', strtotime($notif['created_at'])) ?></div>
                            <span class="font-weight-bold"><?= esc($notif['pemesan']) ?> mengajukan peminjaman baru.</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a class="dropdown-item text-center small text-gray-500" href="<?= site_url('admin/bookings?status=pending') ?>">Tampilkan Semua Peminjaman Pending</a>
            </div>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= session()->get('nama_lengkap') ?></span>
                <img class="img-profile rounded-circle" src="<?= session()->get('photo') ? base_url('uploads/profile/' . session()->get('photo')) : base_url('assets/img/undraw_profile.svg') ?>">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="<?= site_url('admin/profile') ?>"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout</a>
            </div>
        </li>
    </ul>
</nav>