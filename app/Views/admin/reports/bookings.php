<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/reports/bookings') ?>" method="get">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" value="<?= $startDate ?>" required>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="end_date">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="end_date" value="<?= $endDate ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="lab_id">Laboratorium</label>
                        <select name="lab_id" class="form-control">
                            <option value="">Semua Lab</option>
                            <?php foreach ($labs as $lab): ?>
                                <option value="<?= $lab['id'] ?>" <?= ($lab['id'] == $selectedLabId) ? 'selected' : '' ?>>
                                    <?= esc($lab['nama_lab']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="status">Status Peminjaman</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= (($filters['status'] ?? '') == 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= (($filters['status'] ?? '') == 'approved') ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= (($filters['status'] ?? '') == 'rejected') ? 'selected' : '' ?>>Rejected</option>
                            <option value="canceled" <?= (($filters['status'] ?? '') == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="<?= site_url('admin/reports') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($startDate && $endDate): ?>
<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Hasil Laporan Periode <?= date('d M Y', strtotime($startDate)) ?> s/d <?= date('d M Y', strtotime($endDate)) ?></h6>
        <div class="float-right">
            <a href="#" id="printBtn" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak</a>
            <a href="#" id="pdfBtn" target="_blank" class="btn btn-outline-danger btn-sm">Export PDF</a>
            <a href="#" id="excelBtn" class="btn btn-outline-success btn-sm">Export Excel</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" id="reportTable">
                <thead>
                    <tr>
                        <th width="1%" class="text-center">No</th>
                        <th class="text-center">Pemesan</th>
                        <th class="text-center">Laboratorium</th>
                        <th class="text-center">Kegiatan</th>
                        <th class="text-center">Waktu Mulai</th>
                        <th class="text-center">Waktu Selesai</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td><?= esc($booking['pemesan']) ?></td>
                        <td><?= esc($booking['labs_booked']) ?></td>
                        <td><?= esc($booking['judul_kegiatan']) ?></td>
                        <td class="text-center"><?= date('d M Y, H:i', strtotime($booking['waktu_mulai'])) ?></td>
                        <td class="text-center"><?= date('d M Y, H:i', strtotime($booking['waktu_selesai'])) ?></td>
                        <td class="text-center"><?= ucfirst($booking['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Ambil semua elemen form filter
    const startDateInput = document.querySelector('input[name="start_date"]');
    const endDateInput = document.querySelector('input[name="end_date"]');
    const statusInput = document.querySelector('select[name="status"]');
    const labInput = document.querySelector('select[name="lab_id"]'); // Ambil elemen filter lab

    const printBtn = document.getElementById('printBtn');
    const pdfBtn = document.getElementById('pdfBtn');
    const excelBtn = document.getElementById('excelBtn');

    function updateExportLinks() {
        if (!printBtn || !pdfBtn || !excelBtn) return;

        // Buat query string dari semua nilai filter
        const queryString = `?start_date=${startDateInput.value}&end_date=${endDateInput.value}&status=${statusInput.value}&lab_id=${labInput.value}`; // Tambahkan lab_id

        // Update URL pada setiap tombol
        printBtn.href = "<?= site_url('admin/reports/print-bookings') ?>" + queryString;
        pdfBtn.href = "<?= site_url('admin/reports/pdf-bookings') ?>" + queryString;
        excelBtn.href = "<?= site_url('admin/reports/excel-bookings') ?>" + queryString;
    }

    // Panggil fungsi saat halaman dimuat
    updateExportLinks();

    // Tambahkan event listener untuk semua filter
    startDateInput.addEventListener('change', updateExportLinks);
    endDateInput.addEventListener('change', updateExportLinks);
    statusInput.addEventListener('change', updateExportLinks);
    labInput.addEventListener('change', updateExportLinks); // Tambahkan event listener untuk filter lab
});
</script>
<?= $this->endSection() ?>