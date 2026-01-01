<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center" style="margin-top: 100px;">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Ganti Password Anda</h4>
                </div>
                <div class="card-body">
                    <p>Karena password Anda baru saja direset oleh admin, Anda wajib membuat password baru untuk keamanan.</p>
                    
                    <?php $errors = session()->getFlashdata('errors'); ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul>
                            <?php foreach ($errors as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('change-password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="passconf" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="passconf" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger">Simpan Password Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>