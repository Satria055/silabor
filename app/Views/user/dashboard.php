<?= $this->extend('user/layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Riwayat Peminjaman Saya</h1>
    
    <a href="<?= site_url('booking/new') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Buat Peminjaman Baru
    </a>
</div>


<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman</h6>
        
        <form id="searchForm" class="d-none d-sm-inline-block form-inline">
             <div class="input-group">
                <input type="text" id="searchInput" class="form-control bg-light border-0 small" placeholder="Cari kegiatan..." aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="bookingTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Lab</th>
                        <th>Kegiatan</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($my_bookings)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Anda belum memiliki riwayat peminjaman.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($my_bookings as $booking): ?>
                        <tr>
                            <td><?= esc($booking['labs_booked']) ?></td>
                            <td><?= esc($booking['judul_kegiatan']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($booking['waktu_mulai'])) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($booking['waktu_selesai'])) ?></td>
                            <td>
                                <?php 
                                    $status_class = '';
                                    switch($booking['status']) {
                                        case 'approved': $status_class = 'badge-success'; break;
                                        case 'pending': $status_class = 'badge-warning'; break;
                                        case 'rejected': $status_class = 'badge-danger'; break;
                                        case 'canceled': $status_class = 'badge-secondary'; break;
                                        default: $status_class = 'badge-info'; break;
                                    }
                                ?>
                                <span class="badge <?= $status_class ?>"><?= ucfirst($booking['status']) ?></span>
                                <?php if ($booking['status'] === 'rejected' && !empty($booking['catatan_admin'])): ?>
                                    <small class="d-block mt-1 text-danger">
                                        <strong>Alasan:</strong> <?= esc($booking['catatan_admin']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('bookingTable');
    const rows = table.getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        
        // Loop melalui semua baris tabel (mulai dari 1 untuk skip header)
        for (let i = 1; i < rows.length; i++) {
            let kegiatanCell = rows[i].getElementsByTagName('td')[1]; // Kolom kedua adalah 'Kegiatan'
            if (kegiatanCell) {
                let textValue = kegiatanCell.textContent || kegiatanCell.innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
    });
});
</script>

<?= $this->endSection() ?>