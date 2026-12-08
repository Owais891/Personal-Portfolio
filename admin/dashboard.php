<?php
/**
 * admin/dashboard.php — overview with stats and recent messages.
 */
$title = 'Dashboard';
$active = 'dashboard';

// Counts
$counts = [
    'projects' => 0, 'skills' => 0, 'education' => 0, 'experience' => 0,
    'messages' => 0, 'unread' => 0,
];
try {
    foreach (['projects','skills','education','experience','contact_messages'] as $t) {
        $key = $t === 'contact_messages' ? 'messages' : $t;
        $counts[$key] = (int) db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
    }
    $counts['unread'] = (int) db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
} catch (Throwable $e) { /* ignore */ }

// Recent messages
$recent = [];
try {
    $recent = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5')->fetchAll();
} catch (Throwable $e) {}

// Recent projects
$recentProjects = [];
try {
    $recentProjects = db()->query('SELECT * FROM projects ORDER BY id DESC LIMIT 5')->fetchAll();
} catch (Throwable $e) {}

require __DIR__ . '/includes/header.php';
?>

<div class="stat-grid">
    <div class="stat-tile"><i class="fas fa-folder-open"></i><div class="lbl">Projects</div><div class="num"><?= $counts['projects'] ?></div></div>
    <div class="stat-tile"><i class="fas fa-code"></i><div class="lbl">Skills</div><div class="num"><?= $counts['skills'] ?></div></div>
    <div class="stat-tile"><i class="fas fa-graduation-cap"></i><div class="lbl">Education</div><div class="num"><?= $counts['education'] ?></div></div>
    <div class="stat-tile"><i class="fas fa-briefcase"></i><div class="lbl">Experience</div><div class="num"><?= $counts['experience'] ?></div></div>
    <div class="stat-tile"><i class="fas fa-inbox"></i><div class="lbl">Messages</div><div class="num"><?= $counts['messages'] ?></div></div>
    <div class="stat-tile"><i class="fas fa-envelope"></i><div class="lbl">Unread</div><div class="num"><?= $counts['unread'] ?></div></div>
</div>

<div class="panel">
    <div class="panel__head">
        <h2><i class="fas fa-clock-rotate-left"></i> Recent Messages</h2>
        <a href="<?= url('admin/messages.php') ?>" class="btn btn--ghost btn--small">View all</a>
    </div>
    <?php if ($recent): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($recent as $m): ?>
                        <tr>
                            <td><?= e($m['name']) ?></td>
                            <td><?= e(mb_strimwidth($m['subject'], 0, 50, '…')) ?></td>
                            <td><?= e(date('M j, Y H:i', strtotime($m['created_at']))) ?></td>
                            <td><span class="badge <?= $m['is_read'] ? 'badge--read' : 'badge--new' ?>"><?= $m['is_read'] ? 'Read' : 'New' ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty"><i class="fas fa-inbox"></i>No messages yet.</div>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel__head">
        <h2><i class="fas fa-folder"></i> Recent Projects</h2>
        <a href="<?= url('admin/projects.php') ?>" class="btn btn--ghost btn--small">Manage</a>
    </div>
    <?php if ($recentProjects): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Technologies</th><th>Added</th></tr></thead>
                <tbody>
                    <?php foreach ($recentProjects as $p): ?>
                        <tr>
                            <td><?= e($p['title']) ?></td>
                            <td><?= e(mb_strimwidth($p['technologies'], 0, 60, '…')) ?></td>
                            <td><?= e(date('M j, Y', strtotime($p['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty"><i class="fas fa-folder-open"></i>No projects yet. <a href="<?= url('admin/projects.php') ?>">Add one</a>.</div>
    <?php endif; ?>
</div>

<div class="panel">
    <h2 style="margin-bottom:0.8rem;"><i class="fas fa-bolt"></i> Quick Actions</h2>
    <p style="color:var(--text-soft); margin-bottom:1rem;">Manage your portfolio content from here.</p>
    <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <a href="<?= url('admin/projects.php') ?>" class="btn btn--primary btn--small"><i class="fas fa-plus"></i> Add Project</a>
        <a href="<?= url('admin/skills.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-plus"></i> Add Skill</a>
        <a href="<?= url('admin/profile.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-user-pen"></i> Edit Profile</a>
        <a href="<?= url('admin/messages.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-inbox"></i> Read Messages</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
