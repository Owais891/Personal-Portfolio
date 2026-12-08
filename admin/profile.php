<?php
/**
 * admin/profile.php — Update owner profile + upload profile picture + CV.
 * The profile is a single row (id = 1).
 */
$title = 'Profile Settings';
$active = 'profile';

$profile = get_profile();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrf_verify()) {
        flash('err', 'Security token expired.');
        header('Location: ' . url('admin/profile.php'));
        exit;
    }

    $fields = [
        'name' => clean($_POST['name'] ?? ''),
        'title' => clean($_POST['title'] ?? ''),
        'introduction' => clean($_POST['introduction'] ?? ''),
        'description' => clean($_POST['description'] ?? ''),
        'degree' => clean($_POST['degree'] ?? ''),
        'university' => clean($_POST['university'] ?? ''),
        'current_semester' => clean($_POST['current_semester'] ?? ''),
        'career_goal' => clean($_POST['career_goal'] ?? ''),
        'about_text' => clean($_POST['about_text'] ?? ''),
        'career_objective' => clean($_POST['career_objective'] ?? ''),
        'journey_text' => clean($_POST['journey_text'] ?? ''),
    ];

    if ($fields['name'] === '' || $fields['title'] === '') {
        flash('err', 'Name and title are required.');
        header('Location: ' . url('admin/profile.php'));
        exit;
    }

    // Keep existing image / cv
    $imgPath  = $profile['profile_image'] ?? '';
    $cvPath   = $profile['cv_file'] ?? '';

    // Profile image upload
    $img = handle_upload('profile_image', ROOT_PATH . '/uploads/profile', ['jpg','jpeg','png','webp','gif']);
    if ($img === null && !empty($_FILES['profile_image']['name'])) {
        flash('err', 'Profile image upload failed. Use jpg/png/webp under 5MB.');
        header('Location: ' . url('admin/profile.php'));
        exit;
    }
    if ($img !== null) {
        // Remove old image
        if ($imgPath && is_file(ROOT_PATH . '/uploads/profile/' . $imgPath)) { @unlink(ROOT_PATH . '/uploads/profile/' . $imgPath); }
        $imgPath = $img;
    }

    // CV upload
    $cv = handle_upload('cv_file', ROOT_PATH . '/uploads/cv', ['pdf','doc','docx']);
    if ($cv === null && !empty($_FILES['cv_file']['name'])) {
        flash('err', 'CV upload failed. Use pdf, doc, or docx under 5MB.');
        header('Location: ' . url('admin/profile.php'));
        exit;
    }
    if ($cv !== null) {
        if ($cvPath && is_file(ROOT_PATH . '/uploads/cv/' . $cvPath)) { @unlink(ROOT_PATH . '/uploads/cv/' . $cvPath); }
        $cvPath = $cv;
    }

    try {
        $stmt = db()->prepare(
            'UPDATE profile SET name=:name, title=:title, introduction=:intro, description=:desc,
                degree=:degree, university=:uni, current_semester=:sem, career_goal=:goal,
                about_text=:about, career_objective=:obj, journey_text=:journey,
                profile_image=:img, cv_file=:cv WHERE id=1'
        );
        $stmt->execute([
            ':name'=>$fields['name'], ':title'=>$fields['title'], ':intro'=>$fields['introduction'],
            ':desc'=>$fields['description'], ':degree'=>$fields['degree'], ':uni'=>$fields['university'],
            ':sem'=>$fields['current_semester'], ':goal'=>$fields['career_goal'],
            ':about'=>$fields['about_text'], ':obj'=>$fields['career_objective'], ':journey'=>$fields['journey_text'],
            ':img'=>$imgPath, ':cv'=>$cvPath,
        ]);
        flash('ok', 'Profile updated successfully.');
    } catch (Throwable $e) {
        flash('err', 'Could not update profile.');
    }
    header('Location: ' . url('admin/profile.php'));
    exit;
}

$profile = get_profile(); // refresh
$ok  = flash('ok');
$err = flash('err');

$imgSrc = !empty($profile['profile_image'])
    ? upload_url('profile/' . $profile['profile_image'])
    : asset_url('images/profile-placeholder.svg');

require __DIR__ . '/includes/header.php';
?>
<?php if ($ok): ?><div class="alert alert--ok"><i class="fas fa-check-circle"></i><span><?= e($ok) ?></span></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span><?= e($err) ?></span></div><?php endif; ?>

<form method="post" action="<?= url('admin/profile.php') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="panel">
        <div class="panel__head"><h2><i class="fas fa-user"></i> Basic Information</h2></div>
        <div class="form-grid">
            <div class="field">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" value="<?= e($profile['name'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label for="title">Professional Title *</label>
                <input type="text" id="title" name="title" value="<?= e($profile['title'] ?? '') ?>" required>
            </div>
            <div class="field full">
                <label for="introduction">Short Introduction (hero)</label>
                <input type="text" id="introduction" name="introduction" value="<?= e($profile['introduction'] ?? '') ?>">
            </div>
            <div class="field full">
                <label for="description">Description (hero)</label>
                <textarea id="description" name="description"><?= e($profile['description'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2><i class="fas fa-graduation-cap"></i> Education Summary</h2></div>
        <div class="form-grid">
            <div class="field">
                <label for="degree">Degree</label>
                <input type="text" id="degree" name="degree" value="<?= e($profile['degree'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="university">University</label>
                <input type="text" id="university" name="university" value="<?= e($profile['university'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="current_semester">Current Semester</label>
                <input type="text" id="current_semester" name="current_semester" value="<?= e($profile['current_semester'] ?? '') ?>">
            </div>
            <div class="field">
                <label for="career_goal">Career Goal</label>
                <input type="text" id="career_goal" name="career_goal" value="<?= e($profile['career_goal'] ?? '') ?>">
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2><i class="fas fa-pen"></i> About Page Text</h2></div>
        <div class="form-grid">
            <div class="field full">
                <label for="about_text">About Text</label>
                <textarea id="about_text" name="about_text" style="min-height:140px;"><?= e($profile['about_text'] ?? '') ?></textarea>
            </div>
            <div class="field full">
                <label for="career_objective">Career Objective</label>
                <textarea id="career_objective" name="career_objective" style="min-height:120px;"><?= e($profile['career_objective'] ?? '') ?></textarea>
            </div>
            <div class="field full">
                <label for="journey_text">Personal Development Journey</label>
                <textarea id="journey_text" name="journey_text" style="min-height:140px;"><?= e($profile['journey_text'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2><i class="fas fa-image"></i> Profile Picture</h2></div>
        <div class="form-grid">
            <div class="field full">
                <label for="profile_image">Upload new picture</label>
                <input type="file" id="profile_image" name="profile_image" accept="image/*" data-preview="#profilePreview">
                <span class="hint">jpg, png, webp, gif — max 5MB</span>
            </div>
        </div>
        <div class="preview"><img id="profilePreview" src="<?= e($imgSrc) ?>" alt="profile"></div>
    </div>

    <div class="panel">
        <div class="panel__head"><h2><i class="fas fa-file-pdf"></i> CV / Resume</h2></div>
        <div class="form-grid">
            <div class="field full">
                <label for="cv_file">Upload CV</label>
                <input type="file" id="cv_file" name="cv_file" accept=".pdf,.doc,.docx">
                <span class="hint">pdf, doc, docx — max 5MB</span>
            </div>
        </div>
        <?php if (!empty($profile['cv_file'])): ?>
            <p style="margin-top:0.5rem;">Current CV: <a href="<?= upload_url('cv/' . $profile['cv_file']) ?>" target="_blank" style="color:var(--blue-bright);"><i class="fas fa-download"></i> <?= e($profile['cv_file']) ?></a></p>
        <?php else: ?>
            <p style="margin-top:0.5rem; color:var(--text-dim);">No CV uploaded yet. The CV button appears on the portfolio after you upload one.</p>
        <?php endif; ?>
    </div>

    <div style="position:sticky; bottom:0; padding:1rem 0;">
        <button type="submit" class="btn btn--primary"><i class="fas fa-save"></i> Save Profile</button>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
