<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('styles') ?>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
    <style>
        #calendar { font-size: 14px; }
        .fc-event { cursor: pointer; border: none !important; }
        .fc-daygrid-event { white-space: normal !important; align-items: normal !important; }
        .fc-event-title { font-weight: bold; }

        @media (max-width: 767.98px) {
            .fc-header-toolbar {
                flex-direction: column;
                gap: 10px;
            }
            .fc .fc-toolbar-title {
                font-size: 1.25em;
            }
            #lab-filter-wrapper {
                justify-content: center !important;
            }
        }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Jadwal Pemakaian Laboratorium</h1>
        <p class="lead text-muted">Lihat jadwal yang sudah disetujui pada kalender di bawah ini.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light py-3">
            <div id="lab-filter-wrapper" class="d-flex justify-content-end">
                <div class="form-inline">
                    <label for="lab-filter" class="mr-2 font-weight-bold">Tampilkan Lab:</label>
                    <select id="lab-filter" class="form-control" style="width: 250px;">
                        <option value="">Semua Laboratorium</option>
                        <?php foreach($labs as $lab): ?>
                            <option value="<?= $lab['id'] ?>"><?= esc($lab['nama_lab']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div id="calendar-container" style="position: relative; z-index: 0;">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            
            function getToolbarOptions() {
                if (window.innerWidth < 768) {
                    return {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,listWeek'
                    };
                }
                return {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                };
            }
            
            var calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'id',
                initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
                headerToolbar: getToolbarOptions(),
                eventSources: [
                    {
                        url: '<?= site_url('api/bookings') ?>',
                        failure: function() { alert('Terjadi kesalahan saat memuat jadwal!'); }
                    }
                ],
                eventClick: function(info) {
                    alert(
                        'Kegiatan: ' + info.event.title + '\n\n' +
                        'Mulai: ' + info.event.start.toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) + '\n' +
                        'Selesai: ' + (info.event.end ? info.event.end.toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) : 'N/A')
                    );
                }
            });
            calendar.render();

            document.getElementById('lab-filter').addEventListener('change', function() {
                let labId = this.value;
                let newSourceUrl = '<?= site_url('api/bookings') ?>';
                if (labId) { newSourceUrl += '?lab_id=' + labId; }
                calendar.getEventSources().forEach(source => source.remove());
                calendar.addEventSource(newSourceUrl);
            });
            
            window.addEventListener('resize', function() {
                calendar.setOption('headerToolbar', getToolbarOptions());
                if (window.innerWidth < 768) {
                    if (calendar.view.type !== 'listWeek') {
                        calendar.changeView('listWeek');
                    }
                } else {
                    if (calendar.view.type !== 'dayGridMonth') {
                        calendar.changeView('dayGridMonth');
                    }
                }
            });
        });
    </script>
<?= $this->endSection() ?>