<?php
/**
 * admin/education.php — Manage education entries (Add / Edit / Delete).
 */
$title = 'Manage Education';
$active = 'education';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') !== '1') {
    if (!csrf_verify()) { flash('err', 'Security token expired.'); header('Location: ' . url('admin/education.php')); exit; }
    $id    = (int) ($_POST['id'] ?? 0);
    $deg   = clean($_POST['degree'] ?? '');
    $inst  = clean($_POST['institution'] ?? '');
    $start = clean($_POST['start_date'] ?? '');
    $end   = clean($_POST['end_date'] ?? '');
    $desc  = clean($_POST['description'] ?? '');
    $cur   = isset($_POST['is_current']) ? 1 : 0;
    $sort  = (int) ($_POST['sort_order'] ?? 0);
    if ($deg === '' || $inst === '') { flash('err', 'Degree and institution are required.'); }
    else {
        try {
            if ($id > 0) {
                $stmt = db()->prepare('UPDATE education SET degree=:d, institution=:i, start_date=:s, end_date=:e, description=:de, is_current=:c, sort_order=:so WHERE id=:id');
                $stmt->execute([':d'=>$deg, ':i'=>$inst, ':s'=>$start, ':e'=>$end, ':de'=>$desc, ':c'=>$cur, ':so'=>$sort, ':id'=>$id]);
                flash('ok', 'Education entry updated.');
            } else {
                $stmt = db()->prepare('INSERT INTO education (degree, institution, start_date, end_date, description, is_current, sort_order) VALUES (:d,:i,:s,:e,:de,:c,:so)');
                $stmt->execute([':d'=>$deg, ':i'=>$inst, ':s'=>$start, ':e'=>$end, ':de'=>$desc, ':c'=>$cur, ':so'=>$sort]);
                flash('ok', 'Education entry added.');
            }
        } catch (Throwable $e) { flash('err', 'Could not save education entry.'); }
    }
    header('Location: ' . url('admin/education.php'));
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') === '1') {
    if (csrf_verify()) {
        $did = (int) ($_POST['id'] ?? 0);
        if ($did > 0) {
            $del = db()->prepare('DELETE FROM education WHERE id = :id');
            $del->execute([':id' => $did]);
            flash('ok', 'Education entry deleted.');
        }
    }
    header('Location: ' . url('admin/education.php'));
    exit;
}

$rows = get_education();
$edit = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = db()->prepare('SELECT * FROM education WHERE id = :id');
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
        <h2><i class="fas <?= $edit ? 'fa-pen' : 'fa-plus' ?>"></i> <?= $edit ? 'Edit Education' : 'Add Education' ?></h2>
        <?php if ($edit): ?><a href="<?= url('admin/education.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-arrow-left"></i> Back</a><?php endif; ?>
    </div>
    <form method="post" action="<?= url('admin/education.php') ?>">
        <?= csrf_field() ?>
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <div class="field full">
                <label for="degree">Degree / Qualification *</label>
                <input type="text" id="degree" name="degree" value="<?= e($edit['degree'] ?? '') ?>" required>
            </div>
            <div class="field full">
                <label for="institution">Institution *</label>
                <input type="text" id="institution" name="institution" value="<?= e($edit['institution'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="start_date">Start (e.g. 2023)</label>
                <input type="text" id="start_date" name="start_date" value="<?= e($edit['start_date'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="end_date">End (e.g. 2027 or Ongoing)</label>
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
                <label><input type="checkbox" name="is_current" value="1" <?= !empty($edit['is_current']) ? 'checked' : '' ?>> Currently studying here</label>
            </div>
        </div>
        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> <?= $edit ? 'Update' : 'Add' ?></button>
            <?php if ($edit): ?><a href="<?= url('admin/education.php') ?>" class="btn btn--ghost">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel__head"><h2><i class="fas fa-list"></i> Education Entries</h2></div>
    <?php if ($rows): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Degree</th><th>Institution</th><th>Period</th><th>Current</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['degree']) ?></td>
                            <td><?= e($r['institution']) ?></td>
                            <td><?= e(trim(($r['start_date'] ?? '') . ' — ' . ($r['end_date'] ?? ''), ' —')) ?></td>
                            <td><?= $r['is_current'] ? '<span class="badge badge--new">Yes</span>' : '<span class="badge badge--read">No</span>' ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?= url('admin/education.php?action=edit&id=' . $r['id']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-pen"></i></a>
                                    <form method="post" action="<?= url('admin/education.php') ?>" class="confirm-delete" data-confirm="Delete this education entry?">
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
        <div class="empty"><i class="fas fa-graduation-cap"></i>No education entries yet.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
