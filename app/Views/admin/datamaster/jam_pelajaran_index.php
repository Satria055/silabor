<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-header"><a href="<?= site_url('admin/datamaster/jam-pelajaran/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Data</a></div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table class="table table-bordered datatable">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">No</th>
                        <th class="text-center">Nama Sesi</th>
                        <th class="text-center">Waktu Mulai</th>
                        <th class="text-center">Waktu Selesai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach($jam_pelajaran as $jam): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td class="text-center"><?= esc($jam['nama_jam']) ?></td>
                        <td class="text-center"><?= date('H:i', strtotime($jam['waktu_mulai'])) ?></td>
                        <td class="text-center"><?= date('H:i', strtotime($jam['waktu_selesai'])) ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/datamaster/jam-pelajaran/edit/'.$jam['id']) ?>" class="btn btn-warning btn-sm mr-1"><i class="fas fa-pencil-alt"></i></a>
                            <form action="<?= site_url('admin/datamaster/jam-pelajaran/delete/'.$jam['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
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