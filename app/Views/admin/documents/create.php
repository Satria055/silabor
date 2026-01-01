<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/documents/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label>Judul Dokumen</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Deskripsi Singkat</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <div class="form-group"><label>Pilih File</label><input type="file" name="document_file" class="form-control-file" required></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/documents') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>