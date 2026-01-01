<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?? 'Manajemen Tim' ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Anggota Tim</h6>
        <a href="<?= site_url('admin/frontend/teams/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Anggota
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
                        <th width="5%" class="text-center">No</th>
                        <th width="15%" class="text-center">Foto</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Posisi</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($teams as $team): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <img src="<?= base_url('uploads/teams/' . $team['photo']) ?>" alt="<?= esc($team['name']) ?>" width="80">
                        </td>
                        <td class="text-center"><?= esc($team['name']) ?></td>
                        <td class="text-center"><?= esc($team['position']) ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/frontend/teams/edit/' . $team['id']) ?>" class="btn btn-warning btn-sm mb-1" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                            <form action="<?= site_url('admin/frontend/teams/delete/' . $team['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota tim ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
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