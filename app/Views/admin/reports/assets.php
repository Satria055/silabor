<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter"></i> Filter Data</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/reports/assets') ?>" method="get">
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
                        <a href="<?= site_url('admin/reports/assets') ?>" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Data Aset</h6>
        <div class="float-right">
            <a href="<?= site_url('admin/reports/print-assets?lab_id=' . $selectedLabId) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak</a>
            <a href="<?= site_url('admin/reports/pdf-assets?lab_id=' . $selectedLabId) ?>" target="_blank" class="btn btn-outline-danger btn-sm">Export PDF</a>
            <a href="<?= site_url('admin/reports/excel-assets?lab_id=' . $selectedLabId) ?>" class="btn btn-outline-success btn-sm">Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">No</th>
                        <th class="text-center">Kode Aset</th>
                        <th class="text-center">Nama Aset</th>
                        <th class="text-center">Laboratorium</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($assets as $asset): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td class="text-center"><?= esc($asset['kode_aset']) ?></td>
                        <td><?= esc($asset['nama_aset']) ?></td>
                        <td ><?= esc($asset['nama_lab']) ?></td>
                        <td class="text-center"><?= esc($asset['status']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>