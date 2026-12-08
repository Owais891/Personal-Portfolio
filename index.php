<?php
/**
 * index.php — Single-page portfolio (hero, about, skills, projects,
 * education, experience, services, contact). All content is pulled
 * from the MySQL database via PDO.
 */
require_once __DIR__ . '/includes/functions.php';

$profile      = get_profile();
$projects     = get_projects();
$skillsGroup  = get_skills_grouped();
$education    = get_education();
$experience   = get_experience();
$services     = get_services();
$social_links = get_social_links();

$page  = 'home';
$title = ($profile['name'] ?? 'Muhammad Owais Khan') . ' — Full Stack Developer';

$skillLabels = [
    'language' => 'Programming Languages',
    'web'      => 'Web Development',
    'database' => 'Database',
    'other'    => 'Other Technologies',
];
$skillIcons = [
    'language' => 'fas fa-code',
    'web'      => 'fab fa-html5',
    'database' => 'fas fa-database',
    'other'    => 'fas fa-cubes',
];

$profileImg = !empty($profile['profile_image'])
    ? upload_url($profile['profile_image'])
    : asset_url('images/profile-placeholder.svg');

// Hero stats (derived, not invented percentages)
$projectCount = count($projects);
$skillCount   = array_sum(array_map('count', $skillsGroup));

require __DIR__ . '/includes/header.php';
?>

<!-- ===================== HERO ===================== -->
<section class="hero" id="home">
    <div class="hero__grid">
        <div class="hero__intro">
            <span class="hero__tagline"><span class="dot"></span> Available for internships</span>
            <h1 class="hero__name">Hi, I'm <span class="grad"><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></span></h1>
            <div class="hero__title-line">
                I'm a <span class="hero__typed" data-typed="Full Stack Developer|Web Developer|Mobile App Developer|Software Engineering Student">Full Stack Developer</span>
            </div>
            <p class="hero__desc"><?= e($profile['introduction'] ?? '') ?> <?= e($profile['description'] ?? '') ?></p>

            <div class="hero__cta">
                <a href="<?= url('projects.php') ?>" class="btn btn--primary"><i class="fas fa-folder-open"></i> View My Projects</a>
                <?php if (!empty($profile['cv_file'])): ?>
                    <a href="<?= upload_url('cv/' . $profile['cv_file']) ?>" class="btn btn--ghost" target="_blank" rel="noopener"><i class="fas fa-file-pdf"></i> View CV</a>
                <?php endif; ?>
                <a href="<?= url('contact.php') ?>" class="btn btn--ghost"><i class="fas fa-paper-plane"></i> Contact Me</a>
            </div>

            <div class="hero__stats">
                <div class="hero__stat"><div class="num"><?= $projectCount ?></div><div class="lbl">Projects Built</div></div>
                <div class="hero__stat"><div class="num"><?= $skillCount ?></div><div class="lbl">Technologies</div></div>
                <div class="hero__stat"><div class="num"><?= e($profile['current_semester'] ?? '5th') ?></div><div class="lbl">Semester</div></div>
            </div>
        </div>

        <div class="hero__visual">
            <div class="hero__3d"><canvas id="hero-three"></canvas></div>
            <div class="hero__photo-wrap">
                <img class="hero__photo" src="<?= e($profileImg) ?>" alt="<?= e($profile['name'] ?? 'Muhammad Owais Khan') ?>" />
            </div>
            <div class="hero__photo-ring float-slow"></div>
        </div>
    </div>

    <div class="scroll-hint">
        <div class="mouse"></div>
        Scroll
    </div>
</section>

<!-- ===================== ABOUT ===================== -->
<section class="about" id="about">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">About Me</span>
            <h2 class="section-title">Get to know <span class="grad">me</span></h2>
            <p class="section-sub">A passionate Software Engineering student building modern web and mobile applications.</p>
        </div>

        <div class="about__grid">
            <div class="about__photo reveal-left">
                <img src="<?= e($profileImg) ?>" alt="<?= e($profile['name'] ?? 'Muhammad Owais Khan') ?>" loading="lazy" />
            </div>
            <div class="about__info reveal-right">
                <h3><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?> — <?= e($profile['title'] ?? 'Full Stack Developer') ?></h3>
                <p><?= e($profile['about_text'] ?? $profile['description'] ?? '') ?></p>

                <div class="about__facts">
                    <div class="about__fact"><span class="k">Name</span><span class="v"><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></span></div>
                    <div class="about__fact"><span class="k">Degree</span><span class="v"><?= e($profile['degree'] ?? 'BS Software Engineering') ?></span></div>
                    <div class="about__fact"><span class="k">University</span><span class="v"><?= e($profile['university'] ?? 'Riphah International University, Islamabad') ?></span></div>
                    <div class="about__fact"><span class="k">Current Semester</span><span class="v"><?= e($profile['current_semester'] ?? '5th Semester') ?></span></div>
                    <div class="about__fact"><span class="k">Career Goal</span><span class="v"><?= e($profile['career_goal'] ?? 'Full Stack Developer') ?></span></div>
                    <div class="about__fact"><span class="k">Focus</span><span class="v">Full Stack Web & Mobile</span></div>
                </div>

                <h3 style="margin-top:1.4rem;">Career Objective</h3>
                <p><?= e($profile['career_objective'] ?? '') ?></p>

                <div class="stat-grid">
                    <div class="stat-card glass"><i class="fas fa-project-diagram"></i><div class="num"><?= $projectCount ?></div><div class="lbl">Projects Completed</div></div>
                    <div class="stat-card glass"><i class="fas fa-laptop-code"></i><div class="num"><?= $skillCount ?></div><div class="lbl">Technologies</div></div>
                    <div class="stat-card glass"><i class="fas fa-graduation-cap"></i><div class="num"><?= e($profile['current_semester'] ?? '5th') ?></div><div class="lbl">Current Semester</div></div>
                    <div class="stat-card glass"><i class="fas fa-code-branch"></i><div class="num"><?= count(get_education()) ?></div><div class="lbl">Education Entries</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SKILLS ===================== -->
<section class="skills" id="skills">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Skills</span>
            <h2 class="section-title">Technologies I <span class="grad">work with</span></h2>
            <p class="section-sub">A growing toolkit across languages, web, databases, and mobile development.</p>
        </div>

        <div class="skills-grid">
            <?php foreach ($skillLabels as $cat => $label): ?>
                <?php if (empty($skillsGroup[$cat])) continue; ?>
                <div class="skills-group glass reveal" data-delay="<?= (int)array_search($cat, array_keys($skillLabels)) + 1 ?>">
                    <h4><i class="<?= e($skillIcons[$cat] ?? 'fas fa-code') ?>"></i> <?= e($label) ?></h4>
                    <?php foreach ($skillsGroup[$cat] as $s): ?>
                        <div class="skill-card">
                            <div class="ico"><i class="<?= e($s['icon'] ?: 'fas fa-code') ?>"></i></div>
                            <div>
                                <div class="name"><?= e($s['name']) ?></div>
                                <div class="cat"><?= e($label) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== PROJECTS ===================== -->
<section class="projects" id="projects">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Projects</span>
            <h2 class="section-title">Featured <span class="grad">work</span></h2>
            <p class="section-sub">A selection of projects I've designed and built end-to-end.</p>
        </div>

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

        <div style="text-align:center; margin-top:2.5rem;">
            <a href="<?= url('projects.php') ?>" class="btn btn--ghost"><i class="fas fa-th"></i> View all projects</a>
        </div>
    </div>
</section>

<!-- ===================== EDUCATION ===================== -->
<section class="education" id="education">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Education</span>
            <h2 class="section-title">My <span class="grad">learning path</span></h2>
            <p class="section-sub">Academic background and milestones in Software Engineering.</p>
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

<!-- ===================== EXPERIENCE ===================== -->
<section class="experience" id="experience">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Experience</span>
            <h2 class="section-title">Where I'm <span class="grad">heading</span></h2>
            <p class="section-sub">Currently building skills and seeking my first professional opportunity.</p>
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

<!-- ===================== SERVICES ===================== -->
<section class="services" id="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Services</span>
            <h2 class="section-title">What I can <span class="grad">do for you</span></h2>
            <p class="section-sub">Development services I offer across web and mobile platforms.</p>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $i => $s): ?>
                <div class="service-card glass reveal" data-delay="<?= ($i % 4) + 1 ?>">
                    <div class="ico"><i class="<?= e($s['icon']) ?>"></i></div>
                    <h4><?= e($s['title']) ?></h4>
                    <p><?= e($s['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===================== CONTACT ===================== -->
<section class="contact" id="contact">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Contact</span>
            <h2 class="section-title">Let's <span class="grad">connect</span></h2>
            <p class="section-sub">Have a project, internship, or opportunity? Send me a message.</p>
        </div>

        <div class="contact__grid">
            <div class="contact__info reveal-left">
                <div class="glass">
                    <h3>Get in touch</h3>
                    <p>I'm always open to discussing new projects, creative ideas, or internship opportunities.</p>
                </div>
                <div class="contact__links">
                    <a class="contact__link" href="https://github.com/Owais891" target="_blank" rel="noopener"><i class="fab fa-github"></i><span>GitHub Profile</span></a>
                </div>
                <div class="contact__socials">
                    <?php foreach ($social_links as $s): ?>
                        <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($s['platform']) ?>"><i class="<?= e($s['icon']) ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <form class="contact__form glass reveal-right" id="contactForm" action="<?= url('contact.php') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="form-row">
                    <div class="field">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" required>
                    </div>
                </div>
                <div class="field">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="Internship opportunity" required>
                </div>
                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Tell me about the opportunity or project…" required></textarea>
                </div>
                <button type="submit" class="btn btn--primary" style="width:100%; justify-content:center;"><i class="fas fa-paper-plane"></i> Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
