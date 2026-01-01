<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Tata Tertib Laboratorium</h1>
        <p class="lead text-muted">Mohon patuhi peraturan berikut saat menggunakan fasilitas laboratorium.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body" style="line-height: 1.8;">
            <?= $content ?> </div>
    </div>
</div>
<?= $this->endSection() ?>