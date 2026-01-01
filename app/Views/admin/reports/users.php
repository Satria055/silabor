<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Data Pengguna</h6>
        <div class="float-right">
            <a href="<?= site_url('admin/reports/print-users') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak</a>
            <a href="<?= site_url('admin/reports/pdf-users') ?>" target="_blank" class="btn btn-outline-danger btn-sm">Export PDF</a>
            <a href="<?= site_url('admin/reports/excel-users') ?>" class="btn btn-outline-success btn-sm">Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Nama Lengkap</th><th>Username</th><th>Email</th><th>Nomor HP</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr><td><?= esc($user['nama_lengkap']) ?></td><td><?= esc($user['username']) ?></td><td><?= esc($user['email']) ?></td><td><?= esc($user['nomor_hp']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>