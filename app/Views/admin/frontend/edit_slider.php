<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Edit Hero Section</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= site_url('admin/frontend/sliders/update/' . $slider['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="title">Judul Utama</label>
                <input type="text" name="title" class="form-control" value="<?= esc($slider['title']) ?>">
            </div>
            <div class="form-group">
                <label for="subtitle">Subjudul</label>
                <textarea name="subtitle" class="form-control" rows="3"><?= esc($slider['subtitle']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Gambar Latar Belakang (Background) Saat Ini</label><br>
                <?php if ($slider['image']): ?>
                    <img src="<?= base_url('uploads/sliders/' . $slider['image']) ?>" width="300" class="img-thumbnail">
                <?php else: ?>
                    <p class="text-muted">Belum ada gambar.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">Ganti Gambar Latar Belakang</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="image" name="image">
                    <label class="custom-file-label" for="image">Pilih file...</label>
                </div>
                <small class="form-text text-muted">Rekomendasi ukuran: 1920x1080px. Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>
            
            <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Untuk menampilkan nama file di input file bootstrap
$('.custom-file-input').on('change', function() {
   let fileName = $(this).val().split('\\').pop();
   $(this).next('.custom-file-label').addClass("selected").html(fileName);
});
</script>
<?= $this->endSection() ?>