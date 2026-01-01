<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Berita & Pengumuman</h1>
        <p class="lead text-muted">Informasi dan kegiatan terbaru seputar laboratorium.</p>
    </div>

    <?php if (empty($articles)): ?>
        <div class="text-center">
            <p>Belum ada berita yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach($articles as $article): ?>
                <div class="col-lg-4 col-md-6 mb-4 d-flex">
                    <div class="card shadow-sm article-card h-100">
                        
                        <?php if($article['thumbnail']): ?>
                            <a href="<?= site_url('berita/' . $article['slug']) ?>">
                                <img src="<?= base_url('uploads/thumbnails/' . $article['thumbnail']) ?>" class="card-img-top article-card-img" alt="<?= esc($article['title']) ?>">
                            </a>
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title font-weight-bold">
                                <a href="<?= site_url('berita/' . $article['slug']) ?>" class="text-dark"><?= esc($article['title']) ?></a>
                            </h5>
                            <p class="card-text small text-muted mb-2">
                                <i class="fas fa-user"></i> <?= esc($article['author']) ?> &nbsp;&nbsp;
                                <i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($article['created_at'])) ?>
                            </p>
                            <p class="card-text flex-grow-1"><?= esc(mb_substr(strip_tags($article['content']), 0, 100)) ?>...</p>
                            <div class="mt-auto">
                                <a href="<?= site_url('berita/' . $article['slug']) ?>" class="btn btn-primary btn-sm">Baca Selengkapnya &raquo;</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= $pager->links('articles', 'bootstrap_pagination') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>