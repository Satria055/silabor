<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Laporan Peminjaman</h5>
                <p class="card-text">Lihat, cetak, dan ekspor data peminjaman laboratorium berdasarkan rentang tanggal.</p>
                <a href="<?= site_url('admin/reports/bookings') ?>" class="btn btn-primary">Buka Laporan</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Laporan Data Laboratorium</h5>
            <p class="card-text">Ekspor daftar semua laboratorium yang terdaftar dalam sistem.</p>
            <a href="<?= site_url('admin/reports/labs') ?>" class="btn btn-primary">Buka Laporan</a>
        </div></div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Laporan Data Aset</h5>
            <p class="card-text">Ekspor daftar semua aset komputer beserta status dan lokasinya.</p>
            <a href="<?= site_url('admin/reports/assets') ?>" class="btn btn-primary">Buka Laporan</a>
        </div></div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card"><div class="card-body">
            <h5 class="card-title">Laporan Data Pengguna</h5>
            <p class="card-text">Ekspor daftar semua pengguna yang terdaftar dalam sistem.</p>
            <a href="<?= site_url('admin/reports/users') ?>" class="btn btn-primary">Buka Laporan</a>
        </div></div>
    </div>
    
</div>
<?= $this->endSection() ?>