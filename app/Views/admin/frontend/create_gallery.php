<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/frontend/galleries/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label>Judul Foto</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>File Gambar</label><input type="file" name="image" class="form-control-file" required></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/frontend/galleries') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>