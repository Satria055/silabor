<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="<?= site_url('admin/labs/create') ?>" class="btn btn-primary">Tambah Lab Baru</a>
    </div>
    <div class="card-body">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">No</th>
                        <th class="text-center">Nama Lab</th>
                        <th class="text-center">Kapasitas</th>
                        <th class="text-center">Penanggung Jawab</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($labs as $lab): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td class="text-center"><?= esc($lab['nama_lab']) ?></td>
                        <td class="text-center"><?= esc($lab['kapasitas']) ?></td>
                        <td class="text-center"><?= esc($lab['penanggung_jawab']) ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/labs/edit/' . $lab['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= site_url('admin/labs/delete/' . $lab['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>