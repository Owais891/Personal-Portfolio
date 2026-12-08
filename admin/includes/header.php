<?php
/**
 * admin/includes/header.php
 * Renders the admin sidebar + topbar. Expects $title and $active.
 */
$active = $active ?? '';
$adminUser = 'Administrator';
$unreadCount = 0;
try {
    $unreadCount = (int) db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
} catch (Throwable $e) { /* ignore */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title ?? 'Dashboard') ?> — Admin · Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= asset_url('css/admin.css') ?>">
    <script src="<?= asset_url('js/admin.js') ?>" defer></script>
</head>
<body>
<div class="admin">
    <aside class="admin__sidebar">
        <div class="admin__brand">
            <span class="mark">OW</span>
            <div>
                <div class="name">Portfolio</div>
                <div class="role">Admin Panel</div>
            </div>
        </div>
        <nav class="admin__nav">
            <a href="<?= url('admin/dashboard.php') ?>" class="<?= $active === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="<?= url('admin/projects.php') ?>" class="<?= $active === 'projects' ? 'active' : '' ?>"><i class="fas fa-folder-open"></i> Projects</a>
            <a href="<?= url('admin/skills.php') ?>" class="<?= $active === 'skills' ? 'active' : '' ?>"><i class="fas fa-code"></i> Skills</a>
            <a href="<?= url('admin/education.php') ?>" class="<?= $active === 'education' ? 'active' : '' ?>"><i class="fas fa-graduation-cap"></i> Education</a>
            <a href="<?= url('admin/experience.php') ?>" class="<?= $active === 'experience' ? 'active' : '' ?>"><i class="fas fa-briefcase"></i> Experience</a>
            <a href="<?= url('admin/messages.php') ?>" class="<?= $active === 'messages' ? 'active' : '' ?>"><i class="fas fa-inbox"></i> Messages <?= $unreadCount ? '<span class="badge badge--new" style="margin-left:4px;">' . $unreadCount . '</span>' : '' ?></a>
            <div class="sep"></div>
            <a href="<?= url('admin/profile.php') ?>" class="<?= $active === 'profile' ? 'active' : '' ?>"><i class="fas fa-user"></i> Profile</a>
            <a href="<?= url('admin/social.php') ?>" class="<?= $active === 'social' ? 'active' : '' ?>"><i class="fas fa-link"></i> Social Links</a>
            <div class="sep"></div>
            <a href="<?= url('index.php') ?>" target="_blank"><i class="fas fa-up-right-from-square"></i> View Site</a>
        </nav>
    </aside>

    <main class="admin__main">
        <div class="admin__topbar">
            <h1><?= e($title ?? 'Dashboard') ?></h1>
            <div class="actions">
                <div class="admin__user">
                    <span class="uname"><?= e($adminUser) ?></span>
                    <span class="avatar"><?= strtoupper(substr($adminUser, 0, 1)) ?></span>
                </div>
            </div>
        </div>
