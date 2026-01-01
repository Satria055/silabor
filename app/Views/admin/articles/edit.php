<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<form action="<?= site_url('admin/articles/update/'.$article['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Isi Artikel</h6></div>
                <div class="card-body">
                    <div class="form-group"><label for="title">Judul</label><input type="text" id="title" name="title" class="form-control" value="<?= esc($article['title']) ?>" required></div>
                    <div class="form-group"><label for="content">Konten</label><textarea id="myeditor" name="content" class="form-control"><?= esc($article['content']) ?></textarea></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Pengaturan</h6></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="draft" <?= ($article['status'] == 'draft') ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($article['status'] == 'published') ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Thumbnail Saat Ini</label><br>
                        <?php if($article['thumbnail']): ?>
                            <img src="<?= base_url('uploads/thumbnails/' . $article['thumbnail']) ?>" width="200" class="img-thumbnail">
                        <?php else: ?>
                            <p class="text-muted">Tidak ada thumbnail.</p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="thumbnail">Ganti Thumbnail</label>
                        <div class="custom-file"><input type="file" class="custom-file-input" id="thumbnail" name="thumbnail"><label class="custom-file-label" for="thumbnail">Pilih file...</label></div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    <a href="<?= site_url('admin/articles') ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Inisialisasi TinyMCE
  tinymce.init({
    selector: 'textarea#myeditor',
    height: 400,
    plugins: 'lists link image media table code codesample',
    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist | code | table | link image media',
    menubar: false,

    // -- TAMBAHKAN OPSI DI BAWAH INI --
    images_upload_url: '<?= site_url('admin/articles/upload-image') ?>',
    relative_urls: false,
    remove_script_host: false
  });
  // Untuk menampilkan nama file di input
  $('.custom-file-input').on('change', function() { let fileName = $(this).val().split('\\').pop(); $(this).next('.custom-file-label').addClass("selected").html(fileName); });
</script>
<?= $this->endSection() ?>