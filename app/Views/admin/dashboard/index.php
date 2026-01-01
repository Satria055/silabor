<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card bg-light text-dark shadow">
            <div class="card-body">
                <h5 class="mb-0">Selamat Datang, <?= esc(session()->get('nama_lengkap')) ?>!</h5>
                <div class="text-dark-50 small mt-1">Anda telah berhasil login ke Panel Admin.</div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Peminjaman Pending</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pending_bookings_count ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Aset</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalAssets ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Pengguna</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalUsers ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Laboratorium</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalLabs ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-flask fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Penggunaan Laboratorium</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="labUsageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Status Aset</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="assetStatusChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    </div>
            </div>
        </div>
    </div>
</div>


<script src="<?= base_url('assets/vendor/chart.js/Chart.min.js') ?>"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Bar Chart - Penggunaan Laboratorium
    var ctxBar = document.getElementById("labUsageChart");
    var labUsageChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?= $labNames ?? '[]' ?>,
            datasets: [{
                label: "Jumlah Peminjaman",
                backgroundColor: "#4e73df",
                hoverBackgroundColor: "#2e59d9",
                borderColor: "#4e73df",
                data: <?= $bookingCounts ?? '[]' ?>,
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }]
            },
            legend: {
                display: false
            },
        }
    });

    // Pie Chart - Status Aset
    var ctxPie = document.getElementById("assetStatusChart");
    var assetStatusChart = new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: <?= $assetStatusLabels ?? '[]' ?>,
            datasets: [{
                data: <?= $assetStatusCounts ?? '[]' ?>,
                backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'], // Hijau (Baik), Kuning (Perbaikan), Merah (Rusak)
                hoverBackgroundColor: ['#17a673', '#dda20a', '#c73123'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
            },
            legend: {
                display: true,
                position: 'bottom'
            },
            cutoutPercentage: 80,
        },
    });
});
</script>

<?= $this->endSection() ?>