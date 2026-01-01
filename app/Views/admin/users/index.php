<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="users-tab" data-toggle="tab" href="#users" role="tab" aria-controls="users" aria-selected="true">Pengguna</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="admins-tab" data-toggle="tab" href="#admins" role="tab" aria-controls="admins" aria-selected="false">Administrator</a>
            </li>
        </ul>
        <a href="<?= site_url('admin/users/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pengguna Baru
        </a>
    </div>
    <div class="card-body">
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
                <div class="table-responsive">
                    <table class="table table-bordered datatable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="1%" class="text-center">No</th>
                                <th width="5%" class="text-center">Foto</th>
                                <th class="text-center">Nama Lengkap</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Nomor HP</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center">
                                    <img src="<?= $user['photo'] ? base_url('uploads/profile/' . $user['photo']) : base_url('assets/img/undraw_profile.svg') ?>" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                </td>
                                <td><?= esc($user['nama_lengkap']) ?></td>
                                <td class="text-center"><?= esc($user['username']) ?></td>
                                <td class="text-center"><?= esc($user['email']) ?></td>
                                <td class="text-center"><?= esc($user['nomor_hp']) ?></td>
                                <td class="text-center">
                                    <div class="d-flex">
                                        <a href="<?= site_url('admin/users/edit/' . $user['id']) ?>" class="btn btn-warning btn-sm mr-1" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                        <form action="<?= site_url('admin/users/reset-password/' . $user['id']) ?>" method="post" class="d-inline mr-1" onsubmit="return confirm('Reset password pengguna ini?');"><button type="submit" class="btn btn-info btn-sm" title="Reset Password"><i class="fas fa-key"></i></button></form>
                                        <form action="<?= site_url('admin/users/delete/' . $user['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button></form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="admins" role="tabpanel" aria-labelledby="admins-tab">
                <div class="table-responsive">
                    <table class="table table-bordered datatable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">Foto</th>
                                <th class="text-center">Nama Lengkap</th>
                                <th class="text-center">Username</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Nomor HP</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?= $admin['photo'] ? base_url('uploads/profile/' . $admin['photo']) : base_url('assets/img/undraw_profile.svg') ?>" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                </td>
                                <td><?= esc($admin['nama_lengkap']) ?></td>
                                <td class="text-center"><?= esc($admin['username']) ?></td>
                                <td class="text-center"><?= esc($admin['email']) ?></td>
                                <td class="text-center"><?= esc($admin['nomor_hp']) ?></td>
                                <td class="text-center">
                                    <div class="d-flex">
                                        <?php if ($admin['id'] != session()->get('user_id')): ?>
                                            <a href="<?= site_url('admin/users/edit/' . $admin['id']) ?>" class="btn btn-warning btn-sm mr-1" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                            <form action="<?= site_url('admin/users/delete/' . $admin['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus admin ini?');"><input type="hidden" name="_method" value="DELETE"><button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button></form>
                                        <?php else: ?>
                                            <span class="badge badge-light">Akun Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>