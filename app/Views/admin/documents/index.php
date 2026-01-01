<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?? 'Manajemen Unduhan' ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Dokumen</h6>
        <a href="<?= site_url('admin/documents/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Dokumen
        </a>
    </div>
    <div class="card-body">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul Dokumen</th>
                        <th>Deskripsi</th>
                        <th width="20%">File</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada dokumen yang diunggah.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($documents as $doc): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($doc['title']) ?></td>
                            <td><?= esc($doc['description']) ?></td>
                            <td>
                                <a href="<?= base_url('uploads/documents/' . $doc['file_path']) ?>" target="_blank">
                                    <?= esc($doc['file_path']) ?>
                                </a>
                            </td>
                            <td>
                                <form action="<?= site_url('admin/documents/delete/' . $doc['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        </div>
</div>
<?= $this->endSection() ?>