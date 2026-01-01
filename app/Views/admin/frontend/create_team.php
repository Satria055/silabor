<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/frontend/teams/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label>Jabatan</label><input type="text" name="position" class="form-control"></div>
            <div class="form-group"><label>Foto</label><input type="file" name="photo" class="form-control-file" required></div>
            <hr><p><strong>Media Sosial (Opsional)</strong></p>
            <div class="form-group"><label>URL Facebook</label><input type="text" name="facebook_url" class="form-control"></div>
            <div class="form-group"><label>URL Whatsapp</label><input type="text" name="whatsapp_url" class="form-control"></div>
            <div class="form-group"><label>URL Instagram</label><input type="text" name="instagram_url" class="form-control"></div>
            <div class="form-group"><label>URL LinkedIn</label><input type="text" name="linkedin_url" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>