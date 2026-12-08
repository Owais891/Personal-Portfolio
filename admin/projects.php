<?php
/**
 * admin/projects.php — Manage projects (Add / Edit / Delete).
 * Handles POST (create/update) with CSRF + prepared statements + secure upload.
 */
$title = 'Manage Projects';
$active = 'projects';

$action = $_GET['action'] ?? 'list';   // list | new | edit
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* ---- Handle POST (create or update) ---- */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrf_verify()) {
        flash('err', 'Security token expired. Please try again.');
        header('Location: ' . url('admin/projects.php'));
        exit;
    }

    $id          = (int) ($_POST['id'] ?? 0);
    $title_in    = clean($_POST['title'] ?? '');
    $desc_in     = clean($_POST['description'] ?? '');
    $tech_in     = clean($_POST['technologies'] ?? '');
    $github_in   = clean($_POST['github_url'] ?? '');
    $demo_in     = clean($_POST['demo_url'] ?? '');
    $sort_in     = (int) ($_POST['sort_order'] ?? 0);
    $existing    = $_POST['existing_thumbnail'] ?? '';

    $errors = [];
    if ($title_in === '') $errors[] = 'Title is required.';
    if ($desc_in === '')  $errors[] = 'Description is required.';
    if ($tech_in === '')  $errors[] = 'Technologies are required.';

    // Thumbnail upload (optional)
    $thumb = handle_upload('thumbnail', ROOT_PATH . '/uploads/projects', ['jpg','jpeg','png','webp','gif','svg']);
    if ($thumb === null && !empty($_FILES['thumbnail']['name'])) {
        $errors[] = 'Thumbnail upload failed. Use a valid image (jpg, png, webp, gif, svg) under 5MB.';
    }
    $thumbPath = $thumb ?? $existing;

    if (!$errors) {
        try {
            if ($id > 0) {
                $stmt = db()->prepare(
                    'UPDATE projects SET title=:t, description=:d, technologies=:tc, thumbnail=:th,
                         github_url=:g, demo_url=:dm, sort_order=:s WHERE id=:id'
                );
                $stmt->execute([
                    ':t'=>$title_in, ':d'=>$desc_in, ':tc'=>$tech_in, ':th'=>$thumbPath,
                    ':g'=>$github_in, ':dm'=>$demo_in, ':s'=>$sort_in, ':id'=>$id
                ]);
                flash('ok', 'Project updated successfully.');
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO projects (title, description, technologies, thumbnail, github_url, demo_url, sort_order)
                     VALUES (:t,:d,:tc,:th,:g,:dm,:s)'
                );
                $stmt->execute([
                    ':t'=>$title_in, ':d'=>$desc_in, ':tc'=>$tech_in, ':th'=>$thumbPath,
                    ':g'=>$github_in, ':dm'=>$demo_in, ':s'=>$sort_in
                ]);
                flash('ok', 'Project added successfully.');
            }
            header('Location: ' . url('admin/projects.php'));
            exit;
        } catch (Throwable $e) {
            flash('err', 'Could not save project. Please try again.');
        }
    } else {
        flash('err', implode(' ', $errors));
        // Keep entered values by redirecting back to the form
        $keep = $_POST;
    }
}

/* ---- Handle DELETE (POST for safety) ---- */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['delete'] ?? '') === '1') {
    if (csrf_verify()) {
        $did = (int) ($_POST['id'] ?? 0);
        if ($did > 0) {
            // Fetch existing thumbnail to remove file
            $row = db()->prepare('SELECT thumbnail FROM projects WHERE id = :id');
            $row->execute([':id' => $did]);
            $cur = $row->fetchColumn();
            $del = db()->prepare('DELETE FROM projects WHERE id = :id');
            $del->execute([':id' => $did]);
            if ($cur && is_file(ROOT_PATH . '/uploads/projects/' . $cur)) {
                @unlink(ROOT_PATH . '/uploads/projects/' . $cur);
            }
            flash('ok', 'Project deleted.');
        }
    }
    header('Location: ' . url('admin/projects.php'));
    exit;
}

/* ---- Fetch data for view ---- */
$projects = get_projects();
$editProject = null;
if ($action === 'edit' && $editId > 0) {
    $stmt = db()->prepare('SELECT * FROM projects WHERE id = :id');
    $stmt->execute([':id' => $editId]);
    $editProject = $stmt->fetch();
}
$ok  = flash('ok');
$err = flash('err');

require __DIR__ . '/includes/header.php';
?>

<?php if ($ok): ?><div class="alert alert--ok"><i class="fas fa-check-circle"></i><span><?= e($ok) ?></span></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span><?= e($err) ?></span></div><?php endif; ?>

<?php if ($action === 'new' || $action === 'edit'): ?>
    <?php
        $v = $editProject ?? [];
        $f = function($k, $d='') use ($v, $keep) { return e($keep[$k] ?? $v[$k] ?? $d); };
    ?>
    <div class="panel">
        <div class="panel__head">
            <h2><i class="fas <?= $editProject ? 'fa-pen' : 'fa-plus' ?>"></i> <?= $editProject ? 'Edit Project' : 'Add New Project' ?></h2>
            <a href="<?= url('admin/projects.php') ?>" class="btn btn--ghost btn--small"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <form method="post" action="<?= url('admin/projects.php') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if ($editProject): ?><input type="hidden" name="id" value="<?= (int)$editProject['id'] ?>"><?php endif; ?>
            <input type="hidden" name="existing_thumbnail" value="<?= e($editProject['thumbnail'] ?? '') ?>">
            <div class="form-grid">
                <div class="field full">
                    <label for="title">Project Title *</label>
                    <input type="text" id="title" name="title" value="<?= $f('title') ?>" required>
                </div>
                <div class="field full">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required><?= $f('description') ?></textarea>
                </div>
                <div class="field full">
                    <label for="technologies">Technologies * <span class="hint">(comma separated, e.g. PHP, HTML, CSS, JavaScript, MySQL)</span></label>
                    <input type="text" id="technologies" name="technologies" value="<?= $f('technologies') ?>" required>
                </div>
                <div class="field">
                    <label for="github_url">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="<?= $f('github_url') ?>" placeholder="https://github.com/...">
                </div>
                <div class="field">
                    <label for="demo_url">Live Demo URL</label>
                    <input type="url" id="demo_url" name="demo_url" value="<?= $f('demo_url') ?>" placeholder="https://...">
                </div>
                <div class="field">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int)($editProject['sort_order'] ?? 0) ?>">
                </div>
                <div class="field">
                    <label for="thumbnail">Thumbnail Image</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*" data-preview="#thumbPreview">
                    <span class="hint">jpg, png, webp, gif, svg — max 5MB</span>
                    <?php $thumbSrc = !empty($editProject['thumbnail']) ? upload_url('projects/' . $editProject['thumbnail']) : asset_url('images/project-placeholder.svg'); ?>
                    <div class="preview"><img id="thumbPreview" src="<?= e($thumbSrc) ?>" alt="preview"></div>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> <?= $editProject ? 'Update Project' : 'Add Project' ?></button>
                <a href="<?= url('admin/projects.php') ?>" class="btn btn--ghost">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="panel">
        <div class="panel__head">
            <h2><i class="fas fa-folder-open"></i> All Projects (<?= count($projects) ?>)</h2>
            <a href="<?= url('admin/projects.php?action=new') ?>" class="btn btn--primary btn--small"><i class="fas fa-plus"></i> Add Project</a>
        </div>
        <?php if ($projects): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Thumb</th><th>Title</th><th>Technologies</th><th>Order</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $p): ?>
                            <tr>
                                <td class="thumb-cell">
                                    <?php if (!empty($p['thumbnail'])): ?>
                                        <img src="<?= upload_url('projects/' . $p['thumbnail']) ?>" alt="">
                                    <?php else: ?>
                                        <img src="<?= asset_url('images/project-placeholder.svg') ?>" alt="">
                                    <?php endif; ?>
                                </td>
                                <td><?= e($p['title']) ?></td>
                                <td><span class="badge badge--cat"><?= e(mb_strimwidth($p['technologies'], 0, 50, '…')) ?></span></td>
                                <td><?= (int)$p['sort_order'] ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="<?= url('admin/projects.php?action=edit&id=' . $p['id']) ?>" class="btn btn--ghost btn--small"><i class="fas fa-pen"></i></a>
                                        <form method="post" action="<?= url('admin/projects.php') ?>" class="confirm-delete" data-confirm="Delete project &quot;<?= e($p['title']) ?>&quot;?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="delete" value="1">
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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
            <div class="empty"><i class="fas fa-folder-open"></i>No projects yet. <a href="<?= url('admin/projects.php?action=new') ?>">Add your first project</a>.</div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
