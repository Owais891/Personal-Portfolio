<?php
/**
 * admin/messages.php — View contact messages, mark read, delete.
 */
$title = 'Contact Messages';
$active = 'messages';

/* Mark read */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'read') {
    if (csrf_verify()) {
        $mid = (int) ($_POST['id'] ?? 0);
        if ($mid > 0) {
            $stmt = db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
            $stmt->execute([':id' => $mid]);
            flash('ok', 'Message marked as read.');
        }
    }
    header('Location: ' . url('admin/messages.php'));
    exit;
}

/* Delete */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (csrf_verify()) {
        $mid = (int) ($_POST['id'] ?? 0);
        if ($mid > 0) {
            $stmt = db()->prepare('DELETE FROM contact_messages WHERE id = :id');
            $stmt->execute([':id' => $mid]);
            flash('ok', 'Message deleted.');
        }
    }
    header('Location: ' . url('admin/messages.php'));
    exit;
}

/* Fetch — newest first */
$messages = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
$unread = count(array_filter($messages, fn($m) => !$m['is_read']));
$ok  = flash('ok');
$err = flash('err');

require __DIR__ . '/includes/header.php';
?>
<?php if ($ok): ?><div class="alert alert--ok"><i class="fas fa-check-circle"></i><span><?= e($ok) ?></span></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span><?= e($err) ?></span></div><?php endif; ?>

<div class="panel">
    <div class="panel__head">
        <h2><i class="fas fa-inbox"></i> Messages (<?= count($messages) ?>) · <?= $unread ?> unread</h2>
    </div>

    <?php if ($messages): ?>
        <?php foreach ($messages as $m): ?>
            <div class="panel" style="margin-bottom:1rem; <?= $m['is_read'] ? 'opacity:0.85;' : 'border-color:rgba(43,255,136,0.4);' ?>">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap; margin-bottom:0.6rem;">
                    <div>
                        <strong style="font-size:1.05rem;"><?= e($m['name']) ?></strong>
                        <span class="badge <?= $m['is_read'] ? 'badge--read' : 'badge--new' ?>" style="margin-left:0.5rem;"><?= $m['is_read'] ? 'Read' : 'New' ?></span>
                        <div style="color:var(--text-dim); font-size:0.85rem; margin-top:0.2rem;">
                            <i class="fas fa-envelope"></i> <a href="mailto:<?= e($m['email']) ?>" style="color:var(--blue-bright);"><?= e($m['email']) ?></a>
                            &nbsp;·&nbsp; <i class="fas fa-clock"></i> <?= e(date('M j, Y H:i', strtotime($m['created_at']))) ?>
                        </div>
                    </div>
                    <div class="row-actions">
                        <?php if (!$m['is_read']): ?>
                            <form method="post" action="<?= url('admin/messages.php') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="read">
                                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn btn--ghost btn--small"><i class="fas fa-check"></i> Mark read</button>
                            </form>
                        <?php endif; ?>
                        <a href="mailto:<?= e($m['email']) ?>?subject=Re: <?= e($m['subject']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-reply"></i> Reply</a>
                        <form method="post" action="<?= url('admin/messages.php') ?>" class="confirm-delete" data-confirm="Delete this message from <?= e($m['name']) ?>?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                            <button type="submit" class="btn btn--danger btn--small"><i class="fas fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
                <div style="font-family:'Space Grotesk',sans-serif; color:var(--blue-bright); margin-bottom:0.3rem;"><?= e($m['subject']) ?></div>
                <div style="color:var(--text-soft); white-space:pre-wrap;"><?= e($m['message']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty"><i class="fas fa-inbox"></i>No messages yet. When visitors use the contact form, their messages will appear here.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
