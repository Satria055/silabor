<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/datamaster/jam-pelajaran/update/'.$jam['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group"><label>Nama Sesi</label><input type="text" name="nama_jam" class="form-control" value="<?= esc($jam['nama_jam']) ?>" required></div>
            <div class="form-group"><label>Waktu Mulai</label><input type="time" name="waktu_mulai" class="form-control" value="<?= esc($jam['waktu_mulai']) ?>" required></div>
            <div class="form-group"><label>Waktu Selesai</label><input type="time" name="waktu_selesai" class="form-control" value="<?= esc($jam['waktu_selesai']) ?>" required></div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= site_url('admin/datamaster/jam-pelajaran') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>