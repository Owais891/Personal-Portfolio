<?php
/**
 * admin/experience.php — Manage experience entries (Add / Edit / Delete).
 */
$title = 'Manage Experience';
$active = 'experience';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') !== '1') {
    if (!csrf_verify()) { flash('err', 'Security token expired.'); header('Location: ' . url('admin/experience.php')); exit; }
    $id    = (int) ($_POST['id'] ?? 0);
    $role  = clean($_POST['role'] ?? '');
    $org   = clean($_POST['organization'] ?? '');
    $start = clean($_POST['start_date'] ?? '');
    $end   = clean($_POST['end_date'] ?? '');
    $desc  = clean($_POST['description'] ?? '');
    $cur   = isset($_POST['is_current']) ? 1 : 0;
    $sort  = (int) ($_POST['sort_order'] ?? 0);
    if ($role === '') { flash('err', 'Role/title is required.'); }
    else {
        try {
            if ($id > 0) {
                $stmt = db()->prepare('UPDATE experience SET role=:r, organization=:o, start_date=:s, end_date=:e, description=:d, is_current=:c, sort_order=:so WHERE id=:id');
                $stmt->execute([':r'=>$role, ':o'=>$org, ':s'=>$start, ':e'=>$end, ':d'=>$desc, ':c'=>$cur, ':so'=>$sort, ':id'=>$id]);
                flash('ok', 'Experience updated.');
            } else {
                $stmt = db()->prepare('INSERT INTO experience (role, organization, start_date, end_date, description, is_current, sort_order) VALUES (:r,:o,:s,:e,:d,:c,:so)');
                $stmt->execute([':r'=>$role, ':o'=>$org, ':s'=>$start, ':e'=>$end, ':d'=>$desc, ':c'=>$cur, ':so'=>$sort]);
                flash('ok', 'Experience added.');
            }
        } catch (Throwable $e) { flash('err', 'Could not save experience.'); }
    }
    header('Location: ' . url('admin/experience.php'));
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') === '1') {
    if (csrf_verify()) {
        $did = (int) ($_POST['id'] ?? 0);
        if ($did > 0) {
            $del = db()->prepare('DELETE FROM experience WHERE id = :id');
            $del->execute([':id' => $did]);
            flash('ok', 'Experience deleted.');
        }
    }
    header('Location: ' . url('admin/experience.php'));
    exit;
}

$rows = get_experience();
$edit = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = db()->prepare('SELECT * FROM experience WHERE id = :id');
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
        <h2><i class="fas <?= $edit ? 'fa-pen' : 'fa-plus' ?>"></i> <?= $edit ? 'Edit Experience' : 'Add Experience' ?></h2>
        <?php if ($edit): ?><a href="<?= url('admin/experience.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-arrow-left"></i> Back</a><?php endif; ?>
    </div>
    <form method="post" action="<?= url('admin/experience.php') ?>">
        <?= csrf_field() ?>
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <div class="field full">
                <label for="role">Role / Title *</label>
                <input type="text" id="role" name="role" value="<?= e($edit['role'] ?? '') ?>" required>
            </div>
            <div class="field full">
                <label for="organization">Organization <span class="hint">(leave blank if none, e.g. internship-seeking)</span></label>
                <input type="text" id="organization" name="organization" value="<?= e($edit['organization'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="start_date">Start</label>
                <input type="text" id="start_date" name="start_date" value="<?= e($edit['start_date'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="end_date">End</label>
                <input type="text" id="end_date" name="end_date" value="<?= e($edit['end_date'] ?? '') ?>">
            </div>
            <div class="field full">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= e($edit['description'] ?? '') ?></textarea>
            </div>
            <div class="field">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>">
            </div>
            <div class="field">
                <label><input type="checkbox" name="is_current" value="1" <?= !empty($edit['is_current']) ? 'checked' : '' ?>> Current</label>
            </div>
        </div>
        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> <?= $edit ? 'Update' : 'Add' ?></button>
            <?php if ($edit): ?><a href="<?= url('admin/experience.php') ?>" class="btn btn--ghost">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel__head"><h2><i class="fas fa-list"></i> Experience Entries</h2></div>
    <?php if ($rows): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Role</th><th>Organization</th><th>Period</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['role']) ?></td>
                            <td><?= e($r['organization'] ?: '—') ?></td>
                            <td><?= e(trim(($r['start_date'] ?? '') . ' — ' . ($r['end_date'] ?? ''), ' —')) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?= url('admin/experience.php?action=edit&id=' . $r['id']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-pen"></i></a>
                                    <form method="post" action="<?= url('admin/experience.php') ?>" class="confirm-delete" data-confirm="Delete this experience entry?">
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
        <div class="empty"><i class="fas fa-briefcase"></i>No experience entries yet.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
