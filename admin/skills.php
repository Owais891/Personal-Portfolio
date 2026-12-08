<?php
/**
 * admin/skills.php — Manage skills (Add / Edit / Delete).
 */
$title = 'Manage Skills';
$active = 'skills';

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$categories = [
    'language' => 'Programming Languages',
    'web'      => 'Web Development',
    'database' => 'Database',
    'other'    => 'Other Technologies',
];

/* POST create/update */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') !== '1') {
    if (!csrf_verify()) { flash('err', 'Security token expired.'); header('Location: ' . url('admin/skills.php')); exit; }
    $id    = (int) ($_POST['id'] ?? 0);
    $name  = clean($_POST['name'] ?? '');
    $cat   = clean($_POST['category'] ?? 'other');
    $icon  = clean($_POST['icon'] ?? 'fas fa-code');
    $sort  = (int) ($_POST['sort_order'] ?? 0);
    if ($name === '') { flash('err', 'Skill name is required.'); }
    elseif (!isset($categories[$cat])) { flash('err', 'Invalid category.'); }
    else {
        try {
            if ($id > 0) {
                $stmt = db()->prepare('UPDATE skills SET name=:n, category=:c, icon=:i, sort_order=:s WHERE id=:id');
                $stmt->execute([':n'=>$name, ':c'=>$cat, ':i'=>$icon, ':s'=>$sort, ':id'=>$id]);
                flash('ok', 'Skill updated.');
            } else {
                $stmt = db()->prepare('INSERT INTO skills (name, category, icon, sort_order) VALUES (:n,:c,:i,:s)');
                $stmt->execute([':n'=>$name, ':c'=>$cat, ':i'=>$icon, ':s'=>$sort]);
                flash('ok', 'Skill added.');
            }
        } catch (Throwable $e) { flash('err', 'Could not save skill.'); }
    }
    header('Location: ' . url('admin/skills.php'));
    exit;
}

/* DELETE */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') === '1') {
    if (csrf_verify()) {
        $did = (int) ($_POST['id'] ?? 0);
        if ($did > 0) {
            $del = db()->prepare('DELETE FROM skills WHERE id = :id');
            $del->execute([':id' => $did]);
            flash('ok', 'Skill deleted.');
        }
    }
    header('Location: ' . url('admin/skills.php'));
    exit;
}

$skillsGroup = get_skills_grouped();
$editSkill = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = db()->prepare('SELECT * FROM skills WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editSkill = $stmt->fetch();
}
$ok  = flash('ok');
$err = flash('err');

require __DIR__ . '/includes/header.php';
?>
<?php if ($ok): ?><div class="alert alert--ok"><i class="fas fa-check-circle"></i><span><?= e($ok) ?></span></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span><?= e($err) ?></span></div><?php endif; ?>

<div class="panel">
    <div class="panel__head">
        <h2><i class="fas <?= $editSkill ? 'fa-pen' : 'fa-plus' ?>"></i> <?= $editSkill ? 'Edit Skill' : 'Add Skill' ?></h2>
        <?php if ($editSkill): ?><a href="<?= url('admin/skills.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-arrow-left"></i> Back</a><?php endif; ?>
    </div>
    <form method="post" action="<?= url('admin/skills.php') ?>">
        <?= csrf_field() ?>
        <?php if ($editSkill): ?><input type="hidden" name="id" value="<?= (int)$editSkill['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <div class="field">
                <label for="name">Skill Name *</label>
                <input type="text" id="name" name="name" value="<?= e($editSkill['name'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $k => $lbl): ?>
                        <option value="<?= $k ?>" <?= ($editSkill['category'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="icon">Icon class <span class="hint">(Font Awesome, e.g. fab fa-php)</span></label>
                <input type="text" id="icon" name="icon" value="<?= e($editSkill['icon'] ?? 'fas fa-code') ?>" placeholder="fab fa-php">
            </div>
            <div class="field">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= (int)($editSkill['sort_order'] ?? 0) ?>">
            </div>
        </div>
        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> <?= $editSkill ? 'Update' : 'Add' ?> Skill</button>
            <?php if ($editSkill): ?><a href="<?= url('admin/skills.php') ?>" class="btn btn--ghost">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel__head"><h2><i class="fas fa-list"></i> All Skills</h2></div>
    <?php if ($skillsGroup): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Category</th><th>Icon</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($skillsGroup as $cat => $items): ?>
                        <?php foreach ($items as $s): ?>
                            <tr>
                                <td><i class="<?= e($s['icon'] ?: 'fas fa-code') ?>" style="color:var(--blue); margin-right:0.5rem;"></i><?= e($s['name']) ?></td>
                                <td><span class="badge badge--cat"><?= e($categories[$cat] ?? $cat) ?></span></td>
                                <td><code><?= e($s['icon'] ?: '—') ?></code></td>
                                <td><?= (int)$s['sort_order'] ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="<?= url('admin/skills.php?action=edit&id=' . $s['id']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-pen"></i></a>
                                        <form method="post" action="<?= url('admin/skills.php') ?>" class="confirm-delete" data-confirm="Delete skill &quot;<?= e($s['name']) ?>&quot;?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="delete" value="1">
                                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                            <button type="submit" class="btn btn--danger btn--small"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty"><i class="fas fa-code"></i>No skills yet.</div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
