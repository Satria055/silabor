<?= $this->extend('layout/frontend_template') ?>
<?= $this->section('content') ?>
<div class="py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="font-weight-bold mb-3"><?= esc($article['title']) ?></h1>
            <p class="text-muted">
                <i class="fas fa-user"></i> <?= esc($article['author']) ?> &nbsp;&nbsp;
                <i class="fas fa-calendar-alt"></i> <?= date('d F Y', strtotime($article['created_at'])) ?>
            </p>
            <hr>

            <?php if($article['thumbnail']): ?>
                <img src="<?= base_url('uploads/thumbnails/' . $article['thumbnail']) ?>" class="img-fluid rounded my-4" alt="<?= esc($article['title']) ?>">
            <?php endif; ?>

            <div class="article-content" style="line-height: 1.8;">
                <?= $article['content'] ?> </div>
            
            <hr class="my-5">
            <a href="<?= site_url('/berita') ?>">&laquo; Kembali ke Daftar Berita</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>