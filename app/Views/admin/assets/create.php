<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/assets/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="lab_id">Laboratorium</label>
                <select class="form-control" name="lab_id" required>
                    <option value="">-- Pilih Lab --</option>
                    <?php foreach ($labs as $lab): ?>
                        <option value="<?= $lab['id'] ?>"><?= esc($lab['nama_lab']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="kode_aset">Kode Aset</label>
                <input type="text" class="form-control" name="kode_aset" required>
            </div>
            <div class="form-group">
                <label for="nama_aset">Nama Aset</label>
                <input type="text" class="form-control" name="nama_aset" required>
            </div>
            <div class="form-group">
                <label for="spesifikasi">Spesifikasi</label>
                <textarea class="form-control" name="spesifikasi" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" name="status" required>
                    <option value="baik">Baik</option>
                    <option value="perbaikan">Perbaikan</option>
                    <option value="rusak">Rusak</option>
                </select>
            </div>
            <div class="form-group">
                <label for="foto_dokumen">Foto / Dokumen (Opsional)</label>
                <input type="file" class="form-control-file" name="foto_dokumen">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('admin/assets') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>