<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-header">
        <a href="<?= site_url('admin/frontend/galleries/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Foto</a>
    </div>
    <div class="card-body">
        <div class="row">
            <?php foreach($galleries as $item): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="<?= base_url('uploads/gallery/'.$item['image']) ?>" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($item['title']) ?></h5>
                        <form action="<?= site_url('admin/frontend/galleries/delete/'.$item['id']) ?>" method="post" onsubmit="return confirm('Yakin hapus foto ini?');">
                           <input type="hidden" name="_method" value="DELETE">
                           <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>