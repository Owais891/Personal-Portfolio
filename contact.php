<?php
/**
 * contact.php — dedicated contact page + form handler.
 *
 * Handles POST submissions:
 *   - AJAX (header X-Requested-With: fetch) -> returns JSON and exits.
 *   - Normal POST  -> stores message, sets a flash, redirects back (PRG).
 */
require_once __DIR__ . '/includes/functions.php';

$profile      = get_profile();
$social_links = get_social_links();
$page  = 'contact';
$title = 'Contact — ' . ($profile['name'] ?? 'Muhammad Owais Khan');

/* ---- Handle POST ---- */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $result = handle_contact_submission();

    $isAjax = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch')
           || (($_POST['X-Requested-With'] ?? '') === 'fetch');

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
        exit;
    }

    // Normal (non-JS) submit -> PRG pattern
    flash('contact_status', $result['success'] ? 'success' : 'error');
    flash('contact_message', $result['message']);
    flash('contact_errors', $result['errors'] ? implode(' | ', $result['errors']) : '');
    header('Location: ' . strtok($_SERVER['HTTP_REFERER'] ?? url('contact.php'), '#'));
    exit;
}

$status = flash('contact_status');
$msg    = flash('contact_message');
$errs   = flash('contact_errors');

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Get in <span class="grad">Touch</span></h1>
        <p>Have a project, internship, or collaboration in mind? I'd love to hear from you.</p>
        <div class="breadcrumb"><a href="<?= url('index.php') ?>">Home</a> / Contact</div>
    </div>
</section>

<section style="padding-top:1rem;">
    <div class="container">
        <?php if ($status): ?>
            <div class="alert <?= $status === 'success' ? 'alert--ok' : 'alert--err' ?>">
                <i class="fas <?= $status === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <span><?= e($msg) ?><?= $errs ? ' — ' . e($errs) : '' ?></span>
            </div>
        <?php endif; ?>

        <div class="contact__grid">
            <div class="contact__info reveal-left">
                <div class="glass">
                    <h3>Let's talk</h3>
                    <p>Whether you're a recruiter, a company offering an internship, or a fellow developer, feel free to reach out. I usually respond within 24 hours.</p>
                </div>
                <div class="contact__links">
                    <a class="contact__link" href="https://github.com/Owais891" target="_blank" rel="noopener"><i class="fab fa-github"></i><span>GitHub</span></a>
                    <a class="contact__link" href="<?= url('about.php') ?>"><i class="fas fa-user"></i><span>About Me</span></a>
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
