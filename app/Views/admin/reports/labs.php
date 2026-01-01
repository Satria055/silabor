<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Data Laboratorium</h6>
        <div class="float-right">
            <a href="<?= site_url('admin/reports/print-labs') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak</a>
            <a href="<?= site_url('admin/reports/pdf-labs') ?>" target="_blank" class="btn btn-outline-danger btn-sm">Export PDF</a>
            <a href="<?= site_url('admin/reports/excel-labs') ?>" class="btn btn-outline-success btn-sm">Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Nama Lab</th><th>Kapasitas</th><th>Penanggung Jawab</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($labs as $lab): ?>
                    <tr><td><?= esc($lab['nama_lab']) ?></td><td><?= esc($lab['kapasitas']) ?></td><td><?= esc($lab['penanggung_jawab']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>