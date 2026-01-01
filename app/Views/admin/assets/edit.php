<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/assets/update/' . $asset['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="lab_id">Laboratorium</label>
                <select class="form-control" name="lab_id" required>
                    <?php foreach ($labs as $lab): ?>
                        <option value="<?= $lab['id'] ?>" <?= ($lab['id'] == $asset['lab_id']) ? 'selected' : '' ?>>
                            <?= esc($lab['nama_lab']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="kode_aset">Kode Aset</label>
                <input type="text" class="form-control" name="kode_aset" value="<?= esc($asset['kode_aset']) ?>" required>
            </div>
            <div class="form-group">
                <label for="nama_aset">Nama Aset</label>
                <input type="text" class="form-control" name="nama_aset" value="<?= esc($asset['nama_aset']) ?>" required>
            </div>
            <div class="form-group">
                <label for="spesifikasi">Spesifikasi</label>
                <textarea class="form-control" name="spesifikasi" rows="3"><?= esc($asset['spesifikasi']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" name="status" required>
                    <option value="baik" <?= ($asset['status'] == 'baik') ? 'selected' : '' ?>>Baik</option>
                    <option value="perbaikan" <?= ($asset['status'] == 'perbaikan') ? 'selected' : '' ?>>Perbaikan</option>
                    <option value="rusak" <?= ($asset['status'] == 'rusak') ? 'selected' : '' ?>>Rusak</option>
                </select>
            </div>
            <div class="form-group">
                <label>File Saat Ini</label><br>
                <?php if ($asset['foto_dokumen']): ?>
                    <a href="<?= base_url('uploads/assets/' . $asset['foto_dokumen']) ?>" target="_blank">
                        <?= esc($asset['foto_dokumen']) ?>
                    </a>
                <?php else: ?>
                    <p class="text-muted">Tidak ada file</p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="foto_dokumen">Upload File Baru (Opsional)</label>
                <input type="file" class="form-control-file" name="foto_dokumen">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= site_url('admin/assets') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>