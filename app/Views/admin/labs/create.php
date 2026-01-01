<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/labs/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="nama_lab">Nama Laboratorium</label>
                <input type="text" class="form-control" name="nama_lab" required>
            </div>
            <div class="form-group">
                <label for="kapasitas">Kapasitas</label>
                <input type="number" class="form-control" name="kapasitas" required>
            </div>
            <div class="form-group">
                <label for="penanggung_jawab">Penanggung Jawab</label>
                <input type="text" class="form-control" name="penanggung_jawab" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="color">Warna Kalender</label>
                <input type="color" class="form-control" name="color" value="<?= $lab['color'] ?? '#3788d8' ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/labs') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>