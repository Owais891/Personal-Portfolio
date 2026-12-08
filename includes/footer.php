<?php
/**
 * includes/footer.php
 * Closes <main> + page footer with quick links, social icons, copyright.
 */
$social_links = $social_links ?? get_social_links();
$profile      = $profile ?? get_profile();
?>
    </main>

    <!-- ===================== Footer ===================== -->
    <footer class="footer">
        <div class="footer__grid">
            <div class="footer__col footer__brand">
                <h3><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></h3>
                <p><?= e($profile['title'] ?? 'Full Stack Developer') ?></p>
                <p class="footer__tagline"><?= e($profile['introduction'] ?? '') ?></p>
            </div>

            <div class="footer__col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?= url('index.php') ?>">Home</a></li>
                    <li><a href="<?= url('about.php') ?>">About</a></li>
                    <li><a href="<?= url('projects.php') ?>">Projects</a></li>
                    <li><a href="<?= url('contact.php') ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4>Sections</h4>
                <ul>
                    <li><a href="<?= url('index.php#skills') ?>">Skills</a></li>
                    <li><a href="<?= url('index.php#education') ?>">Education</a></li>
                    <li><a href="<?= url('index.php#services') ?>">Services</a></li>
                    <li><a href="<?= url('admin/dashboard.php') ?>">Admin</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4>Connect</h4>
                <div class="footer__social">
                    <?php foreach ($social_links as $s): ?>
                        <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($s['platform']) ?>">
                            <i class="<?= e($s['icon']) ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="footer__bottom">
            <p>&copy; <?= date('Y') ?> <?= e($profile['name'] ?? 'Muhammad Owais Khan') ?>. All rights reserved.</p>
            <p>Built with PHP, MySQL &amp; Three.js.</p>
        </div>
    </footer>

    <!-- ===================== Toast ===================== -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    </body>
</html>
