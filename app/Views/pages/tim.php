<?= $this->extend('layout/frontend_template') ?>

<?= $this->section('content') ?>
<div class="py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold">Tim Laboratorium</h1>
        <p class="lead text-muted">Orang-orang di balik pengelolaan laboratorium kami.</p>
    </div>

    <div class="row justify-content-center">
        <?php if (empty($teams)): ?>
            <div class="col-12 text-center">
                <p>Data tim belum tersedia.</p>
            </div>
        <?php else: ?>
            <?php foreach ($teams as $member): ?>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="team-card text-center">
                    <img src="<?= base_url('uploads/teams/'.$member['photo']) ?>" class="team-photo" alt="<?= esc($member['name']) ?>">
                    <h5 class="card-title mb-0 font-weight-bold"><?= esc($member['name']) ?></h5>
                    <div class="card-text text-black-50 mb-3"><?= esc($member['position']) ?></div>
                    
                    <div class="team-social mt-3">
                        <?php if($member['whatsapp_url']): ?><a href="<?= $member['whatsapp_url'] ?>" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                        <?php if($member['facebook_url']): ?><a href="<?= $member['facebook_url'] ?>" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                        <?php if($member['linkedin_url']): ?><a href="<?= $member['linkedin_url'] ?>" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                        <?php if($member['instagram_url']): ?><a href="<?= $member['instagram_url'] ?>" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>