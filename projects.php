<?php
/**
 * projects.php — dedicated projects listing page.
 */
require_once __DIR__ . '/includes/functions.php';

$profile      = get_profile();
$projects     = get_projects();
$social_links = get_social_links();
$page  = 'projects';
$title = 'Projects — ' . ($profile['name'] ?? 'Muhammad Owais Khan');

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>My <span class="grad">Projects</span></h1>
        <p>A collection of applications and systems I've designed and built.</p>
        <div class="breadcrumb"><a href="<?= url('index.php') ?>">Home</a> / Projects</div>
    </div>
</section>

<section style="padding-top:1rem;">
    <div class="container">
        <div class="projects-grid">
            <?php foreach ($projects as $i => $p):
                $thumb = !empty($p['thumbnail'])
                    ? upload_url('projects/' . $p['thumbnail'])
                    : asset_url('images/project-placeholder.svg');
                $techs = array_filter(array_map('trim', explode(',', $p['technologies'])));
            ?>
                <article class="project-card glass reveal" data-delay="<?= ($i % 4) + 1 ?>">
                    <div class="project-card__img">
                        <img src="<?= e($thumb) ?>" alt="<?= e($p['title']) ?>" loading="lazy" />
                    </div>
                    <div class="project-card__body">
                        <h3 class="project-card__title"><?= e($p['title']) ?></h3>
                        <p class="project-card__desc"><?= e($p['description']) ?></p>
                        <div class="project-card__tags">
                            <?php foreach ($techs as $t): ?>
                                <span><?= e($t) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-card__links">
                            <a href="<?= e($p['github_url'] ?: 'https://github.com/Owais891') ?>" class="btn btn--ghost btn--small" target="_blank" rel="noopener" aria-label="Open project GitHub or Muhammad Owais Khan's GitHub profile"><i class="fab fa-github"></i> GitHub</a>
                            <?php if (!empty($p['demo_url']) && $p['demo_url'] !== '#'): ?>
                                <a href="<?= e($p['demo_url']) ?>" class="btn btn--primary btn--small" target="_blank" rel="noopener" aria-label="Open live demo for <?= e($p['title']) ?>"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (!$projects): ?>
            <div class="empty"><i class="fas fa-folder-open"></i>No projects yet. Check back soon.</div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
