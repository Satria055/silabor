<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>

<section class="hero-section text-center" style="background-image: url('<?= $hero['image'] ? base_url('uploads/sliders/' . $hero['image']) : base_url('assets/img/hero-background.jpg') ?>');">
    <div class="container">
        <h1 class="font-weight-bold text-uppercase"><?= esc($hero['title'] ?? 'Sistem Peminjaman Laboratorium') ?></h1>
        <p class="lead my-4"><?= esc($hero['subtitle'] ?? 'Kelola semua kebutuhan laboratorium Anda di satu tempat.') ?></p>
        <a href="<?= site_url('booking/new') ?>" class="btn btn-primary btn-lg mt-3">Mulai Pinjam Sekarang</a>
    </div>
</section>

<section class="services-section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold">Layanan Kami</h2>
            <p class="lead text-muted">Fitur utama yang kami sediakan untuk memudahkan Anda.</p>
        </div>
        <div class="row">
            <?php if (!empty($services)): ?>
                <?php foreach($services as $service): ?>
                    <div class="col-lg-4 mb-4">
                        <div class="service-card text-center h-100">
                            <div class="service-icon">
                                <i class="<?= esc($service['icon']) ?>"></i>
                            </div>
                            <h3><?= esc($service['title']) ?></h3>
                            <p><?= esc($service['description']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="flow-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold">Alur Peminjaman Mudah</h2>
            <p class="lead text-muted">Hanya dalam 4 langkah sederhana, laboratorium siap Anda gunakan.</p>
        </div>
        <div class="row text-center">
            <div class="col-md-3 flow-step">
                <div class="flow-icon"><i class="fas fa-user-plus"></i></div>
                <h5>Langkah 1</h5>
                <p>Buat Akun & Login</p>
            </div>
            <div class="col-md-3 flow-step">
                <div class="flow-icon"><i class="fas fa-calendar-check"></i></div>
                <h5>Langkah 2</h5>
                <p>Ajukan Peminjaman</p>
            </div>
            <div class="col-md-3 flow-step">
                <div class="flow-icon"><i class="fas fa-hourglass-half"></i></div>
                <h5>Langkah 3</h5>
                <p>Tunggu Persetujuan</p>
            </div>
            <div class="col-md-3 flow-step">
                <div class="flow-icon"><i class="fas fa-door-open"></i></div>
                <h5>Langkah 4</h5>
                <p>Gunakan Laboratorium</p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>