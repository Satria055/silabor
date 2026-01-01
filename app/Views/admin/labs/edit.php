<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <a href="<?= site_url('admin/labs') ?>"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">

        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                <?php foreach ($errors as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/labs/update/' . $lab['id']) ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="nama_lab">Nama Laboratorium</label>
                <input type="text" class="form-control" name="nama_lab" value="<?= esc($lab['nama_lab']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="kapasitas">Kapasitas</label>
                <input type="number" class="form-control" name="kapasitas" value="<?= esc($lab['kapasitas']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="penanggung_jawab">Penanggung Jawab</label>
                <input type="text" class="form-control" name="penanggung_jawab" value="<?= esc($lab['penanggung_jawab']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"><?= esc($lab['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="color">Warna Kalender</label>
                <input type="color" class="form-control" name="color" value="<?= $lab['color'] ?? '#3788d8' ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Data</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>