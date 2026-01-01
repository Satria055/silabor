<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="<?= site_url('admin/bookings') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/bookings/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="user_id"><strong>1. Pilih Pengguna (Pemesan)</strong></label>
                <select class="form-control" name="user_id" id="user_id" required>
                    <option value="">-- Pilih Pengguna --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>"><?= esc($user['nama_lengkap']) ?> (<?= esc($user['username']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="judul_kegiatan">2. Isi Judul Kegiatan</label>
                <input type="text" class="form-control" name="judul_kegiatan" id="judul_kegiatan" required>
            </div>

            <div class="form-group">
                <label>3. Pilih Tipe Kegiatan</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipe_kegiatan" id="tipe_kbm" value="kbm" checked>
                        <label class="form-check-label" for="tipe_kbm">KBM (Kegiatan Belajar Mengajar)</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipe_kegiatan" id="tipe_khusus" value="khusus">
                        <label class="form-check-label" for="tipe_khusus">Kegiatan Khusus</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="lab_ids">4. Pilih Satu atau Lebih Laboratorium</label>
                <div class="card card-body" style="max-height: 200px; overflow-y: auto;">
                    <?php foreach ($labs as $lab): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="lab_ids[]" value="<?= $lab['id'] ?>" id="lab_<?= $lab['id'] ?>">
                            <label class="form-check-label" for="lab_<?= $lab['id'] ?>">
                                <?= esc($lab['nama_lab']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <hr>
            
            <div class="form-group">
                <label>5. Pilih Metode Input Waktu</label>
                <div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="metode_waktu" id="metode_jam_pelajaran" value="jam_pelajaran" checked><label class="form-check-label" for="metode_jam_pelajaran">Berdasarkan Jam Pelajaran</label></div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="metode_waktu" id="metode_manual" value="manual"><label class="form-check-label" for="metode_manual">Input Manual</label></div>
                </div>
            </div>

            <div id="jam-pelajaran-fields">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="tanggal">Pilih Tanggal</label><input type="date" class="form-control" id="tanggal"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="sesi_jam">Pilih Sesi Jam</label><select class="form-control" id="sesi_jam" name="sesi_jam_id"><option value="">-- Pilih Sesi --</option><?php foreach ($jam_pelajaran as $jam): ?><option value="<?= $jam['id'] ?>" data-times="<?= $jam['waktu_mulai'].'|'.$jam['waktu_selesai'] ?>"><?= esc($jam['nama_jam']) ?> (<?= date('H:i', strtotime($jam['waktu_mulai'])) ?> - <?= date('H:i', strtotime($jam['waktu_selesai'])) ?>)</option><?php endforeach; ?></select></div></div>
                </div>
            </div>

            <div id="manual-fields" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">Tanggal Selesai (Kosongkan jika 1 hari)</label>
                            <input type="date" class="form-control" id="end_date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_time">Jam Mulai</label>
                            <input type="time" class="form-control" id="start_time">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_time">Jam Selesai</label>
                            <input type="time" class="form-control" id="end_time">
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="start_date" id="hidden_start_date">
            <input type="hidden" name="end_date" id="hidden_end_date">
            <input type="hidden" name="start_time" id="hidden_start_time">
            <input type="hidden" name="end_time" id="hidden_end_time">
            
            <div id="schedule-conflict-warning" class="alert alert-danger mt-3" style="display: none;"></div>
            
            <div class="form-group mt-3" id="upload-surat-container" style="display: none;">
                <label for="surat_peminjaman">6. Upload Surat Peminjaman</label>
                <div class="custom-file"><input type="file" class="custom-file-input" id="surat_peminjaman" name="surat_peminjaman"><label class="custom-file-label" for="surat_peminjaman">Pilih file...</label></div>
                <small id="file-name-display" class="form-text text-muted mt-2"></small>
            </div>

            <button type="submit" id="submit-booking" class="btn btn-primary mt-3">Simpan Peminjaman</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // --- Logika untuk menampilkan/menyembunyikan field ---
    $('input[name="tipe_kegiatan"]').on('change', function() {
        $('#upload-surat-container').toggle(this.value === 'khusus');
        $('#surat_peminjaman').prop('required', this.value === 'khusus');
    });

    $('input[name="metode_waktu"]').on('change', function() {
        $('#jam-pelajaran-fields').toggle(this.value === 'jam_pelajaran');
        $('#manual-fields').toggle(this.value === 'manual');
        checkSchedule(); 
    });

    $('.custom-file-input').on('change', function() {
       let fileName = $(this).val().split('\\').pop();
       $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // --- Fungsi utama untuk cek jadwal bentrok ---
    function checkSchedule() {
        const labIds = $('input[name="lab_ids[]"]:checked').map((_, el) => $(el).val()).get();
        const metode = $('input[name="metode_waktu"]:checked').val();
        
        if (labIds.length === 0) {
            $('#schedule-conflict-warning').hide();
            $('#submit-booking').prop('disabled', false);
            return;
        }

        let datesToCheck = [];
        
        if (metode === 'jam_pelajaran') {
            const tanggal = $('#tanggal').val();
            const sesiTimes = $('#sesi_jam').find('option:selected').data('times');
            if (tanggal && sesiTimes) {
                const [mulai, selesai] = sesiTimes.split('|');
                datesToCheck.push({
                    start: `${tanggal} ${mulai}`,
                    end: `${tanggal} ${selesai}`
                });
            }
        } else { // Metode Manual
            const startDate = $('#start_date').val();
            let endDate = $('#end_date').val();
            const startTime = $('#start_time').val();
            const endTime = $('#end_time').val();

            if (!endDate || endDate < startDate) {
                endDate = startDate;
            }

            if (startDate && startTime && endTime) {
                let currentDate = new Date(startDate + 'T00:00:00');
                const lastDate = new Date(endDate + 'T00:00:00');
                
                while (currentDate <= lastDate) {
                    const year = currentDate.getFullYear();
                    const month = String(currentDate.getMonth() + 1).padStart(2, '0'); // getMonth() 0-indexed
                    const day = String(currentDate.getDate()).padStart(2, '0');
                    const dateStr = `${year}-${month}-${day}`;
                    datesToCheck.push({
                        start: `${dateStr} ${startTime}`,
                        end: `${dateStr} ${endTime}`
                    });
                    currentDate.setDate(currentDate.getDate() + 1);
                }
            }
        }

        if (datesToCheck.length > 0) {
            // Kirim semua tanggal yang akan diperiksa ke API
            $.ajax({
                url: "<?= site_url('api/bookings/check-conflict-batch') ?>", // Menggunakan API yang sudah dibuat
                type: "POST",
                data: {
                    lab_ids: labIds,
                    dates: datesToCheck,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.hasConflict) {
                        const details = response.conflict_details;
                        
                        // Buat pesan error yang lebih detail
                        const errorMessage = `
                            <strong>JADWAL BENTROK PADA TANGGAL ${response.conflict_date.toUpperCase()}</strong><br>
                            <small>
                                Laboratorium <strong>${details.lab}</strong> sudah digunakan untuk kegiatan 
                                "<em>${details.kegiatan}</em>" pada pukul <strong>${details.waktu_mulai} - ${details.waktu_selesai}</strong>.
                            </small>
                        `;

                        $('#schedule-conflict-warning').html(errorMessage).show();
                        $('#submit-booking').prop('disabled', true);
                    } else {
                        $('#schedule-conflict-warning').hide();
                        $('#submit-booking').prop('disabled', false);
                    }
                },
                error: function() {
                    $('#schedule-conflict-warning').text('Gagal memeriksa jadwal. Silakan coba lagi.').show();
                    $('#submit-booking').prop('disabled', true);
                }
            });
        }
    }
    
    // --- Fungsi untuk mengisi hidden input sebelum form submit ---
    $('form').submit(function() {
        const metode = $('input[name="metode_waktu"]:checked').val();
        if (metode === 'jam_pelajaran') {
            const tanggal = $('#tanggal').val();
            const sesiTimes = $('#sesi_jam').find('option:selected').data('times');
            if (tanggal && sesiTimes) {
                const [mulai, selesai] = sesiTimes.split('|');
                $('#hidden_start_date').val(tanggal);
                $('#hidden_start_time').val(mulai);
                $('#hidden_end_time').val(selesai);
            }
        } else {
            $('#hidden_start_date').val($('#start_date').val());
            $('#hidden_end_date').val($('#end_date').val());
            $('#hidden_start_time').val($('#start_time').val());
            $('#hidden_end_time').val($('#end_time').val());
        }
    });

    // Pemicu pengecekan
    $('input[name="lab_ids[]"], input[name="metode_waktu"], #tanggal, #sesi_jam, #start_date, #end_date, #start_time, #end_time').on('change', checkSchedule);
});
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>