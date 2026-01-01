<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="<?= site_url('admin/bookings') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/bookings/update/' . $booking['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label><strong>Pemesan</strong></label>
                <input type="text" class="form-control" value="<?= esc($booking['pemesan']) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="judul_kegiatan">Judul Kegiatan</label>
                <input type="text" class="form-control" name="judul_kegiatan" id="judul_kegiatan" value="<?= esc($booking['judul_kegiatan']) ?>" required>
            </div>

            <div class="form-group">
                <label for="lab_ids">Pilih Satu atau Lebih Laboratorium</label>
                <div class="card card-body" style="max-height: 200px; overflow-y: auto;">
                    <?php foreach ($labs as $lab): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="lab_ids[]" value="<?= $lab['id'] ?>" id="lab_<?= $lab['id'] ?>"
                                <?= in_array($lab['id'], $booked_lab_ids) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="lab_<?= $lab['id'] ?>">
                                <?= esc($lab['nama_lab']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="waktu_mulai">Waktu Mulai</label>
                        <input type="datetime-local" class="form-control" id="waktu_mulai" name="waktu_mulai" value="<?= date('Y-m-d\TH:i', strtotime($booking['waktu_mulai'])) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="waktu_selesai">Waktu Selesai</label>
                        <input type="datetime-local" class="form-control" id="waktu_selesai" name="waktu_selesai" value="<?= date('Y-m-d\TH:i', strtotime($booking['waktu_selesai'])) ?>" required>
                    </div>
                </div>
            </div>
            
            <div id="schedule-conflict-warning" class="alert alert-danger mt-3" style="display: none;"></div>

            <button type="submit" id="submit-booking" class="btn btn-primary mt-3">Update Peminjaman</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    function checkSchedule() {
        const labIds = $('input[name="lab_ids[]"]:checked').map(function() {
            return $(this).val();
        }).get();

        const startTime = $('#waktu_mulai').val();
        const endTime = $('#waktu_selesai').val();
        const bookingId = <?= $booking['id'] ?>; // ID booking saat ini untuk dikecualikan dari pengecekan

        if (labIds.length > 0 && startTime && endTime) {
            $.ajax({
                url: "<?= site_url('api/bookings/check-conflict') ?>",
                type: "POST",
                data: {
                    'lab_ids': labIds,
                    'waktu_mulai': startTime,
                    'waktu_selesai': endTime,
                    'exclude_booking_id': bookingId, // Kirim ID untuk eksklusi
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.hasConflict) {
                        $('#schedule-conflict-warning').text('JADWAL BENTROK! Salah satu lab yang dipilih sudah terisi pada rentang waktu ini.').show();
                        $('#submit-booking').prop('disabled', true);
                    } else {
                        $('#schedule-conflict-warning').hide();
                        $('#submit-booking').prop('disabled', false);
                    }
                }
            });
        } else {
            $('#schedule-conflict-warning').hide();
            $('#submit-booking').prop('disabled', false);
        }
    }

    // Panggil checkSchedule saat halaman dimuat dan saat ada perubahan
    checkSchedule();
    $('input[name="lab_ids[]"], #waktu_mulai, #waktu_selesai').on('change', checkSchedule);
});
</script>
<?= $this->endSection() ?>