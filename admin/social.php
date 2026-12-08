<?php
/**
 * admin/social.php — Manage social links (Add / Edit / Delete).
 */
$title = 'Social Links';
$active = 'social';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') !== '1') {
    if (!csrf_verify()) { flash('err', 'Security token expired.'); header('Location: ' . url('admin/social.php')); exit; }
    $id    = (int) ($_POST['id'] ?? 0);
    $plat  = clean($_POST['platform'] ?? '');
    $urlIn = clean($_POST['url'] ?? '');
    $icon  = clean($_POST['icon'] ?? 'fab fa-link');
    $sort  = (int) ($_POST['sort_order'] ?? 0);
    if ($plat === '' || $urlIn === '') { flash('err', 'Platform and URL are required.'); }
    elseif (!filter_var($urlIn, FILTER_VALIDATE_URL) && !str_starts_with($urlIn, 'mailto:')) { flash('err', 'Please enter a valid URL or mailto: link.'); }
    else {
        try {
            if ($id > 0) {
                $stmt = db()->prepare('UPDATE social_links SET platform=:p, url=:u, icon=:i, sort_order=:s WHERE id=:id');
                $stmt->execute([':p'=>$plat, ':u'=>$urlIn, ':i'=>$icon, ':s'=>$sort, ':id'=>$id]);
                flash('ok', 'Social link updated.');
            } else {
                $stmt = db()->prepare('INSERT INTO social_links (platform, url, icon, sort_order) VALUES (:p,:u,:i,:s)');
                $stmt->execute([':p'=>$plat, ':u'=>$urlIn, ':i'=>$icon, ':s'=>$sort]);
                flash('ok', 'Social link added.');
            }
        } catch (Throwable $e) { flash('err', 'Could not save social link.'); }
    }
    header('Location: ' . url('admin/social.php'));
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') === '1') {
    if (csrf_verify()) {
        $did = (int) ($_POST['id'] ?? 0);
        if ($did > 0) {
            $del = db()->prepare('DELETE FROM social_links WHERE id = :id');
            $del->execute([':id' => $did]);
            flash('ok', 'Social link deleted.');
        }
    }
    header('Location: ' . url('admin/social.php'));
    exit;
}

$rows = get_social_links();
$edit = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = db()->prepare('SELECT * FROM social_links WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $edit = $stmt->fetch();
}
$ok  = flash('ok');
$err = flash('err');

require __DIR__ . '/includes/header.php';
?>
<?php if ($ok): ?><div class="alert alert--ok"><i class="fas fa-check-circle"></i><span><?= e($ok) ?></span></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span><?= e($err) ?></span></div><?php endif; ?>

<div class="panel">
    <div class="panel__head">
        <h2><i class="fas <?= $edit ? 'fa-pen' : 'fa-plus' ?>"></i> <?= $edit ? 'Edit Social Link' : 'Add Social Link' ?></h2>
        <?php if ($edit): ?><a href="<?= url('admin/social.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-arrow-left"></i> Back</a><?php endif; ?>
    </div>
    <form method="post" action="<?= url('admin/social.php') ?>">
        <?= csrf_field() ?>
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <div class="field">
                <label for="platform">Platform *</label>
                <input type="text" id="platform" name="platform" value="<?= e($edit['platform'] ?? '') ?>" placeholder="GitHub, LinkedIn, Email…" required>
            </div>
            <div class="field">
                <label for="icon">Icon class</label>
                <input type="text" id="icon" name="icon" value="<?= e($edit['icon'] ?? 'fab fa-github') ?>" placeholder="fab fa-github">
            </div>
            <div class="field full">
                <label for="url">URL *</label>
                <input type="text" id="url" name="url" value="<?= e($edit['url'] ?? '') ?>" placeholder="https://github.com/username" required>
            </div>
            <div class="field">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
            </div>
        </div>
        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> <?= $edit ? 'Update' : 'Add' ?></button>
            <?php if ($edit): ?><a href="<?= url('admin/social.php') ?>" class="btn btn--ghost">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel__head"><h2><i class="fas fa-list"></i> Social Links</h2></div>
    <?php if ($rows): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Platform</th><th>URL</th><th>Icon</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><i class="<?= e($r['icon'] ?: 'fas fa-link') ?>" style="color:var(--blue); margin-right:0.5rem;"></i><?= e($r['platform']) ?></td>
                            <td><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener" style="color:var(--blue-bright);"><?= e(mb_strimwidth($r['url'], 0, 50, '…')) ?></a></td>
                            <td><code><?= e($r['icon'] ?: '—') ?></code></td>
                            <td><?= (int)$r['sort_order'] ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?= url('admin/social.php?action=edit&id=' . $r['id']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-pen"></i></a>
                                    <form method="post" action="<?= url('admin/social.php') ?>" class="confirm-delete" data-confirm="Delete this social link?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="delete" value="1">
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button type="submit" class="btn btn--danger btn--small"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty"><i class="fas fa-link"></i>No social links yet.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
