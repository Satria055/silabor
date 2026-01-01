<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter"></i> Filter Data</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/assets') ?>" method="get">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="lab_id">Berdasarkan Laboratorium</label>
                        <select name="lab_id" id="lab_id" class="form-control">
                            <option value="">-- Tampilkan Semua --</option>
                            <?php foreach ($labs as $lab): ?>
                                <option value="<?= $lab['id'] ?>" <?= ($lab['id'] == $selectedLabId) ? 'selected' : '' ?>>
                                    <?= esc($lab['nama_lab']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="<?= site_url('admin/assets') ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="<?= site_url('admin/assets/create') ?>" class="btn btn-primary">Tambah Aset Baru</a>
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
                        <th class="text-center">Kode Aset</th>
                        <th class="text-center">Nama Aset</th>
                        <th class="text-center">Lab</th>
                        <th class="text-center">Status</th>
                        <th width="15%" class="text-center">Aksi</th> </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($assets as $asset): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td class="text-center"><?= esc($asset['kode_aset']) ?></td>
                        <td><?= esc($asset['nama_aset']) ?></td>
                        <td><?= esc($asset['nama_lab']) ?></td>
                        <td class="text-center"><span class="badge badge-info"><?= esc(ucfirst($asset['status'])) ?></span></td>
                        <td class="text-center">
                            <?php if ($asset['foto_dokumen']): ?>
                                <a href="<?= base_url('uploads/assets/' . $asset['foto_dokumen']) ?>" class="btn btn-info btn-sm" target="_blank" title="Lihat File">
                                    <i class="fas fa-eye"></i>
                                </a>
                            <?php endif; ?>

                            <a href="<?= site_url('admin/assets/edit/' . $asset['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <form action="<?= site_url('admin/assets/delete/' . $asset['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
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