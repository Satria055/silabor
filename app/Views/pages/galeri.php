<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Galeri Laboratorium</h1>
        <p class="lead text-muted">Dokumentasi fasilitas dan kegiatan di laboratorium kami.</p>
    </div>
    
    <?php if (empty($galleries)): ?>
        <div class="text-center">
            <p>Belum ada foto di galeri.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($galleries as $item): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="<?= base_url('uploads/gallery/'.$item['image']) ?>" 
                   data-lightbox="lab-gallery" 
                   data-title="<?= esc($item['title']) ?>"
                   class="gallery-item">
                    
                    <img src="<?= base_url('uploads/gallery/'.$item['image']) ?>" class="img-fluid rounded shadow-sm" alt="<?= esc($item['title']) ?>">
                    
                    <div class="gallery-overlay">
                        <div class="gallery-text">
                            <i class="fas fa-search-plus"></i>
                            <p class="mb-0 mt-2"><?= esc($item['title']) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>