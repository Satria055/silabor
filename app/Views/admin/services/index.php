<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header"><a href="<?= site_url('admin/services/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Layanan</a></div>
    <div class="card-body">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered datatable">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">No Urut</th>
                        <th class="text-center">Ikon</th>
                        <th class="text-center">Judul</th>
                        <th class="text-center">Deskripsi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($services as $service): ?>
                    <tr>
                        <td class="text-center"><?= esc($service['order_no']) ?></td>
                        <td class="text-center"><i class="<?= esc($service['icon']) ?>"></i></td>
                        <td class="text-center"><?= esc($service['title']) ?></td>
                        <td><?= esc($service['description']) ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/services/edit/'.$service['id']) ?>" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i></a>
                            <form action="<?= site_url('admin/services/delete/'.$service['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                               <?= csrf_field() ?> <input type="hidden" name="_method" value="DELETE"><button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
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