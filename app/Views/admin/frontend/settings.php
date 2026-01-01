<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/frontend/settings/update') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="tata_tertib_content"><strong>Konten Halaman Tata Tertib</strong></label>
                
                <textarea id="myeditor" name="tata_tertib_content" class="form-control" rows="15">
                    <?= esc($settings['tata_tertib_content'] ?? '') ?>
                </textarea>
                
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  tinymce.init({
    selector: 'textarea#myeditor',
    plugins: 'lists link image media table codesample code',
    toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table | link image media',
    height: 400,
    menubar: false
  });
</script>
<?= $this->endSection() ?>