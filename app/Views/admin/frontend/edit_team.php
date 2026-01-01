<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/frontend/teams/update/'.$team['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" class="form-control" value="<?= esc($team['name']) ?>" required></div>
            <div class="form-group"><label>Jabatan</label><input type="text" name="position" class="form-control" value="<?= esc($team['position']) ?>"></div>
            <div class="form-group"><label>Foto Saat Ini</label><br><img src="<?= base_url('uploads/teams/'.$team['photo']) ?>" width="100" class="img-thumbnail"></div>
            <div class="form-group"><label>Ganti Foto</label><input type="file" name="photo" class="form-control-file"></div>
            <hr><p><strong>Media Sosial (Opsional)</strong></p>
            <div class="form-group"><label>URL Facebook</label><input type="text" name="facebook_url" class="form-control" value="<?= esc($team['facebook_url']) ?>"></div>
            <div class="form-group"><label>URL Whatsapp</label><input type="text" name="whatsapp_url" class="form-control" value="<?= esc($team['whatsapp_url']) ?>"></div>
            <div class="form-group"><label>URL Instagram</label><input type="text" name="instagram_url" class="form-control" value="<?= esc($team['instagram_url']) ?>"></div>
            <div class="form-group"><label>URL LinkedIn</label><input type="text" name="linkedin_url" class="form-control" value="<?= esc($team['linkedin_url']) ?>"></div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>