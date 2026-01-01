<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter"></i> Filter Data</h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/bookings') ?>" method="get">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="start_date">Dari Tanggal</label>
                        <input type="date" class="form-control" name="start_date" value="<?= esc($filters['start_date'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="end_date">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="end_date" value="<?= esc($filters['end_date'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= (($filters['status'] ?? '') == 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= (($filters['status'] ?? '') == 'approved') ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= (($filters['status'] ?? '') == 'rejected') ? 'selected' : '' ?>>Rejected</option>
                            <option value="canceled" <?= (($filters['status'] ?? '') == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($pendingGroups)): ?>
    <?php foreach ($pendingGroups as $groupId => $group): ?>
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-layer-group"></i> Rangkaian Peminjaman Perlu Persetujuan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <p class="mb-1"><strong>Judul Kegiatan:</strong> <?= esc($group[0]['judul_kegiatan']) ?></p>
                        <p class="mb-1"><strong>Pemesan:</strong> <?= esc($group[0]['pemesan']) ?></p>
                        <p class="mb-1"><strong>Lab Dipesan:</strong> <?= esc($group[0]['labs_booked']) ?></p>
                        <p class="mb-0"><strong>Jadwal:</strong> Setiap hari dari <?= date('d M Y', strtotime(end($group)['waktu_mulai'])) ?> s/d <?= date('d M Y', strtotime($group[0]['waktu_mulai'])) ?>, pukul <?= date('H:i', strtotime($group[0]['waktu_mulai'])) ?> - <?= date('H:i', strtotime($group[0]['waktu_selesai'])) ?></p>
                    </div>
                    <div class="col-md-4 d-flex align-items-center justify-content-end">
                        <button type="button" class="btn btn-danger mr-2" data-toggle="modal" data-target="#rejectGroupModal" data-group-id="<?= $groupId ?>" data-group-title="<?= esc($group[0]['judul_kegiatan']) ?>">
                            <i class="fas fa-times fa-fw"></i> Tolak Semua
                        </button>
                        <form action="<?= site_url('admin/bookings/approve-group/' . $groupId) ?>" method="post" onsubmit="return confirm('Setujui semua <?= count($group) ?> peminjaman dalam rangkaian ini?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-double fa-fw"></i> Setujui Semua
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman</h6>
        <a href="<?= site_url('admin/bookings/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/bookings/delete-multiple') ?>" method="post" id="bulkDeleteForm">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger btn-sm mb-3" id="bulkDeleteBtn" disabled>
                <i class="fas fa-trash-alt"></i> Hapus yang Ditandai
            </button>
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
        </form>
            <div class="table-responsive">
                <table class="table table-bordered datatable" id="bookingTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="1%"><input type="checkbox" id="checkAll" form="bulkDeleteForm"></th>
                            <th width="1%" class="text-center">No</th>
                            <th class="text-center">Pemesan</th>
                            <th class="text-center">Lab Dipesan</th>
                            <th class="text-center">Kegiatan</th>
                            <th class="text-center">Waktu</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($otherBookings) && empty($pendingGroups)): ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data peminjaman.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($otherBookings as $groupId => $bookingsInGroup): ?>
                                <?php foreach ($bookingsInGroup as $booking): ?>
                                    <tr>
                                        <td><input type="checkbox" name="booking_ids[]" class="check-item" value="<?= $booking['id'] ?>" form="bulkDeleteForm"></td>
                                        <td class="text-center"><?= $i++ ?></td>
                                        <td><?= esc($booking['pemesan']) ?></td>
                                        <td class="text-center"><?= esc($booking['labs_booked']) ?></td>
                                        <td><?= esc($booking['judul_kegiatan']) ?></td>
                                        <td>
                                            <small>
                                                Mulai: <?= date('d M Y, H:i', strtotime($booking['waktu_mulai'])) ?><br>
                                                Selesai: <?= date('d M Y, H:i', strtotime($booking['waktu_selesai'])) ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <?php 
                                                $status_class = '';
                                                switch($booking['status']) {
                                                    case 'approved': $status_class = 'badge-success'; break;
                                                    case 'pending': $status_class = 'badge-warning'; break;
                                                    case 'rejected': $status_class = 'badge-danger'; break;
                                                    default: $status_class = 'badge-secondary'; break;
                                                }
                                            ?>
                                            <span class="badge <?= $status_class ?>"><?= ucfirst($booking['status']) ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                
                                                <?php if ($booking['surat_peminjaman']): ?>
                                                    <a href="<?= base_url('uploads/surat_peminjaman/' . $booking['surat_peminjaman']) ?>" target="_blank" class="btn btn-info btn-sm mr-1" title="Lihat Surat"><i class="fas fa-file-alt"></i></a>
                                                <?php endif; ?>

                                                <?php if ($booking['status'] == 'pending'): ?>
                                                    <a href="<?= site_url('admin/bookings/edit/' . $booking['id']) ?>" class="btn btn-warning btn-sm mr-1" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                                    
                                                    <form action="<?= site_url('admin/bookings/approve/' . $booking['id']) ?>" method="post" class="mr-1" onsubmit="return confirm('Setujui peminjaman ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-success btn-sm" title="Setujui"><i class="fas fa-check"></i></button>
                                                    </form>
                                                    
                                                    <button type="button" class="btn btn-danger btn-sm" title="Tolak" data-toggle="modal" data-target="#rejectModal" data-id="<?= $booking['id'] ?>"><i class="fas fa-times"></i></button>

                                                <?php elseif ($booking['status'] == 'approved'): ?>
                                                    <form action="<?= site_url('admin/bookings/cancel/' . $booking['id']) ?>" method="post" onsubmit="return confirm('Batalkan peminjaman ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-secondary btn-sm" title="Batalkan"><i class="fas fa-ban"></i></button>
                                                    </form>
                                                <?php endif; ?>
                                                <form action="<?= site_url('admin/bookings/delete/' . $booking['id']) ?>" method="post" class="ml-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data peminjaman ini secara permanen?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-dark btn-sm" title="Hapus Permanen">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
    </div>
</div>
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="rejectForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Peminjaman</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Anda akan menolak peminjaman ini. Harap berikan alasan penolakan (opsional):</p>
                    <textarea name="catatan_admin" class="form-control" rows="3"></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="rejectGroupModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" id="rejectGroupForm" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Rangkaian Peminjaman</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan menolak seluruh rangkaian peminjaman untuk: <strong id="rejectGroupTitle"></strong></p>
                    <p>Harap berikan alasan penolakan (opsional):</p>
                    <textarea name="catatan_admin" class="form-control" rows="3"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Semua</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Modal untuk tolak individual
    $('#rejectModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var bookingId = button.data('id');
        var form = $('#rejectForm');
        form.attr('action', '<?= site_url('admin/bookings/reject/') ?>' + bookingId);
    });

    // Modal baru untuk tolak grup
    $('#rejectGroupModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var groupId = button.data('group-id');
        var groupTitle = button.data('group-title');

        var modal = $(this);
        modal.find('#rejectGroupTitle').text(groupTitle);
        modal.find('#rejectGroupForm').attr('action', '<?= site_url('admin/bookings/reject-group/') ?>' + groupId);
    });

    $(document).ready(function() {
        const checkAll = $('#checkAll');
        const checkItems = $('.check-item');
        const bulkDeleteBtn = $('#bulkDeleteBtn');

        // Fungsi untuk toggle tombol hapus
        function toggleBulkButton() {
            const checkedCount = $('.check-item:checked').length;
            bulkDeleteBtn.prop('disabled', checkedCount === 0);
        }

        // Aksi saat "Check All" diklik
        checkAll.on('click', function() {
            checkItems.prop('checked', $(this).prop('checked'));
            toggleBulkButton();
        });

        // Aksi saat item individual diklik
        checkItems.on('click', function() {
            if (!$(this).prop('checked')) {
                checkAll.prop('checked', false);
            }
            toggleBulkButton();
        });

        // Konfirmasi sebelum submit form hapus massal
        $('#bulkDeleteForm').on('submit', function(e) {
            const checkedCount = $('.check-item:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Silakan tandai setidaknya satu data untuk dihapus.');
                return false;
            }
            if (!confirm('Apakah Anda yakin ingin menghapus ' + checkedCount + ' data peminjaman yang ditandai? Aksi ini tidak dapat dibatalkan.')) {
                e.preventDefault();
            }
        });
    });
</script>
<?= $this->endSection() ?>