<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow mb-4">
    <div class="card-header"><a href="<?= site_url('admin/articles/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tulis Artikel Baru</a></div>
    <div class="card-body">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered datatable">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Thumbnail</th>
                        <th class="text-center">Judul Artikel</th>
                        <th class="text-center">Author</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach($articles as $article): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td class="text-center">
                            <?php if($article['thumbnail']): ?>
                                <img src="<?= base_url('uploads/thumbnails/' . $article['thumbnail']) ?>" alt="<?= esc($article['title']) ?>" width="100">
                            <?php endif; ?>
                        </td>
                        <td><?= esc($article['title']) ?></td>
                        <td class="text-center"><?= esc($article['author']) ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= ($article['status'] == 'published') ? 'success' : 'secondary' ?>">
                                <?= ucfirst($article['status']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/articles/edit/'.$article['id']) ?>" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i></a>
                            <form action="<?= site_url('admin/articles/delete/'.$article['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus artikel ini?');">
                               <?= csrf_field() ?> <input type="hidden" name="_method" value="DELETE"><button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>