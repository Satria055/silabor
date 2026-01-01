<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Pusat Unduhan</h1>
        <p class="lead text-muted">Unduh dokumen dan format surat yang Anda perlukan di sini.</p>
    </div>

        <?php if (empty($documents)): ?>
            <div class="text-center">
                <p>Belum ada dokumen yang tersedia untuk diunduh.</p>
            </div>
        <?php else: ?>
            <?php foreach($documents as $doc): ?>
            
            <a href="<?= base_url('uploads/documents/' . $doc['file_path']) ?>" 
               class="download-item" 
               download="<?= esc($doc['title']) . '.' . pathinfo($doc['file_path'], PATHINFO_EXTENSION) ?>">

                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-file-alt download-icon"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-1 font-weight-bold text-primary"><?= esc($doc['title']) ?></h5>
                            <small class="text-nowrap"><i class="fas fa-download"></i> Unduh</small>
                        </div>
                        <p class="mb-1 text-muted"><?= esc($doc['description']) ?></p>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
</div>
<?= $this->endSection() ?>