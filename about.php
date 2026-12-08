<?php
/**
 * about.php — dedicated About page (profile + education + experience).
 */
require_once __DIR__ . '/includes/functions.php';

$profile      = get_profile();
$education    = get_education();
$experience   = get_experience();
$social_links = get_social_links();
$page  = 'about';
$title = 'About — ' . ($profile['name'] ?? 'Muhammad Owais Khan');

$profileImg = !empty($profile['profile_image'])
    ? upload_url($profile['profile_image'])
    : asset_url('images/profile-placeholder.svg');

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>About <span class="grad">Me</span></h1>
        <p><?= e($profile['title'] ?? 'Full Stack Developer') ?> · <?= e($profile['degree'] ?? 'BS Software Engineering') ?></p>
        <div class="breadcrumb"><a href="<?= url('index.php') ?>">Home</a> / About</div>
    </div>
</section>

<section style="padding-top:1rem;">
    <div class="container">
        <div class="about__grid">
            <div class="about__photo reveal-left">
                <img src="<?= e($profileImg) ?>" alt="<?= e($profile['name'] ?? 'Muhammad Owais Khan') ?>" loading="lazy" />
            </div>
            <div class="about__info reveal-right">
                <h3><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></h3>
                <p><?= e($profile['about_text'] ?? $profile['description'] ?? '') ?></p>

                <div class="about__facts">
                    <div class="about__fact"><span class="k">Name</span><span class="v"><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></span></div>
                    <div class="about__fact"><span class="k">Degree</span><span class="v"><?= e($profile['degree'] ?? 'BS Software Engineering') ?></span></div>
                    <div class="about__fact"><span class="k">University</span><span class="v"><?= e($profile['university'] ?? 'Riphah International University, Islamabad') ?></span></div>
                    <div class="about__fact"><span class="k">Semester</span><span class="v"><?= e($profile['current_semester'] ?? '5th Semester') ?></span></div>
                    <div class="about__fact"><span class="k">Career Goal</span><span class="v"><?= e($profile['career_goal'] ?? 'Full Stack Developer') ?></span></div>
                    <div class="about__fact"><span class="k">Focus</span><span class="v">Full Stack Web & Mobile</span></div>
                </div>

                <h3 style="margin-top:1.4rem;">Personal Development Journey</h3>
                <p><?= e($profile['journey_text'] ?? '') ?></p>

                <h3 style="margin-top:1.4rem;">Career Objective</h3>
                <p><?= e($profile['career_objective'] ?? '') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Education -->
<section id="education">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Education</span>
            <h2 class="section-title">My <span class="grad">learning path</span></h2>
        </div>
        <div class="timeline">
            <?php foreach ($education as $ed): ?>
                <div class="timeline__item <?= $ed['is_current'] ? 'is-current' : '' ?> reveal-left">
                    <div class="timeline__card glass">
                        <h4><?= e($ed['degree']) ?></h4>
                        <div class="inst"><?= e($ed['institution']) ?></div>
                        <div class="when"><?= e(trim(($ed['start_date'] ?? '') . ' — ' . ($ed['end_date'] ?? '')), ' —') ?></div>
                        <?php if (!empty($ed['description'])): ?><p><?= e($ed['description']) ?></p><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Experience -->
<section id="experience">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Experience</span>
            <h2 class="section-title">Where I'm <span class="grad">heading</span></h2>
        </div>
        <div class="experience-grid">
            <?php foreach ($experience as $ex): ?>
                <div class="exp-card glass reveal-scale">
                    <div class="ico"><i class="fas fa-rocket"></i></div>
                    <h4><?= e($ex['role']) ?></h4>
                    <p><?= e($ex['description']) ?></p>
                    <?php if (!empty($ex['organization'])): ?>
                        <div class="badge"><?= e($ex['organization']) ?></div>
                    <?php else: ?>
                        <a href="<?= url('contact.php') ?>" class="btn btn--primary" style="margin-top:1.2rem;"><i class="fas fa-handshake"></i> Hire / Offer Internship</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
