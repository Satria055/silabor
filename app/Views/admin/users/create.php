<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">

        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                <?php foreach ($errors as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/users/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" name="username" value="<?= old('username') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" value="<?= old('email') ?>" required>
            </div>
             <div class="form-group">
                <label for="nomor_hp">Nomor HP</label>
                <input type="text" class="form-control" name="nomor_hp" value="<?= old('nomor_hp') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="form-group">
                <label for="passconf">Konfirmasi Password</label>
                <input type="password" class="form-control" name="passconf" required>
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" class="form-control" required>
                    <option value="user" <?= (old('role') == 'user') ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= (old('role') == 'admin') ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>