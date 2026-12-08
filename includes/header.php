<?php
/**
 * includes/header.php
 * Shared <head> + navigation + loading screen + hero background canvas.
 *
 * Expects $page var (optional) to mark the active nav item.
 * Pulls profile + social links from the database.
 */
require_once __DIR__ . '/functions.php';

$profile      = get_profile();
$social_links = get_social_links();
$page         = $page ?? 'home';

$profileImg = !empty($profile['profile_image'])
    ? upload_url($profile['profile_image'])
    : asset_url('images/profile-placeholder.svg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($profile['description'] ?? 'Portfolio of Muhammad Owais Khan, a Full Stack Developer and Software Engineering student.') ?>">
    <meta name="author" content="<?= e($profile['name'] ?? 'Muhammad Owais Khan') ?>">
    <meta name="theme-color" content="#0a0a16">
    <title><?= e($title ?? SITE_TITLE) ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer">

    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/animations.css') ?>">

    <!-- GSAP + ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <!-- Three.js (module) -->
    <script type="importmap">
    {
      "imports": {
        "three": "https://cdnjs.cloudflare.com/ajax/libs/three.js/0.160.0/three.module.js"
      }
    }
    </script>
    <script type="module" src="<?= asset_url('js/three-scene.js') ?>" defer></script>

    <!-- Main scripts -->
    <script src="<?= asset_url('js/animations.js') ?>" defer></script>
    <script src="<?= asset_url('js/main.js') ?>" defer></script>
</head>
<body data-page="<?= e($page) ?>">

    <!-- ===================== Loading Screen ===================== -->
    <div class="loader" id="loader" aria-hidden="true">
        <div class="loader__core">
            <div class="loader__ring"></div>
            <div class="loader__ring loader__ring--2"></div>
            <div class="loader__text">OWAIS<span>.dev</span></div>
        </div>
        <div class="loader__bar"><span></span></div>
    </div>

    <!-- ===================== Particle / canvas background ===================== -->
    <canvas id="bg-particles" aria-hidden="true"></canvas>

    <!-- ===================== Custom cursor ===================== -->
    <div class="cursor" id="cursor" aria-hidden="true"></div>
    <div class="cursor-dot" id="cursor-dot" aria-hidden="true"></div>

    <!-- ===================== Navbar ===================== -->
    <header class="nav" id="nav">
        <div class="nav__inner">
            <a href="<?= url('index.php') ?>" class="nav__brand" aria-label="Home">
                <span class="nav__brand-mark">OW</span>
                <span class="nav__brand-name"><?= e($profile['name'] ?? 'Muhammad Owais Khan') ?></span>
            </a>

            <nav class="nav__menu" id="navMenu" aria-label="Primary">
                <a href="<?= url('index.php') ?>" class="<?= $page === 'home' ? 'active' : '' ?>">Home</a>
                <a href="<?= url('about.php') ?>" class="<?= $page === 'about' ? 'active' : '' ?>">About</a>
                <a href="<?= url('projects.php') ?>" class="<?= $page === 'projects' ? 'active' : '' ?>">Projects</a>
                <a href="<?= url('index.php#skills') ?>">Skills</a>
                <a href="<?= url('index.php#services') ?>">Services</a>
                <a href="<?= url('contact.php') ?>" class="<?= $page === 'contact' ? 'active' : '' ?>">Contact</a>
            </nav>

            <button class="nav__toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- ===================== Back to top ===================== -->
    <button class="to-top" id="toTop" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <main id="main">
