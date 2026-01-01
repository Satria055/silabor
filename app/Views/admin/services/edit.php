<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/services/update/'.$service['id']) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="form-group"><label>Ikon</label><input type="text" name="icon" class="form-control" value="<?= esc($service['icon']) ?>" required><small class="form-text text-muted">Contoh: <strong>fas fa-calendar-alt</strong>. Ambil dari <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>.</small></div>
            <div class="form-group"><label>Judul</label><input type="text" name="title" class="form-control" value="<?= esc($service['title']) ?>" required></div>
            <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control" rows="3"><?= esc($service['description']) ?></textarea></div>
            <div class="form-group"><label>Nomor Urut</label><input type="number" name="order_no" class="form-control" value="<?= esc($service['order_no']) ?>"></div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= site_url('admin/services') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>