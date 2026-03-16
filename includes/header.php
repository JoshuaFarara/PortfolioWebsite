<?php
/**
 * header.php — Global Header & Navigation
 * ProjectPortfolio | Instructor Engagement Platform
 */
$current_page = $page ?? 'home';

$nav_items = [
    'home'       => ['icon' => 'bi-house-fill',        'label' => 'Home'],
    'dashboard'  => ['icon' => 'bi-speedometer2',      'label' => 'Dashboard'],
    'roster'     => ['icon' => 'bi-people-fill',        'label' => 'Roster'],
    'attendance' => ['icon' => 'bi-calendar-check-fill','label' => 'Attendance'],
    'projects'   => ['icon' => 'bi-folder2-open',       'label' => 'Projects'],
    'activities' => ['icon' => 'bi-controller',         'label' => 'Activities'],
    'launcher'   => ['icon' => 'bi-rocket-takeoff-fill','label' => 'Launcher'],
];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?> — <?= ucfirst($current_page) ?></title>

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Syne (display) + DM Sans (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap"
          rel="stylesheet">
    <!-- App styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css">
</head>
<body>

<!-- ── Sidebar Navigation ────────────────────────────────────────────────── -->
<div class="pp-sidebar d-flex flex-column">
    <!-- Brand -->
    <a href="<?= BASE_URL ?>/?page=home" class="pp-brand">
        <span class="pp-brand-icon"><i class="bi bi-layers-fill"></i></span>
        <span class="pp-brand-text">Project<strong>Portfolio</strong></span>
    </a>

    <hr class="pp-divider">

    <!-- Nav links -->
    <nav class="pp-nav flex-grow-1">
        <?php foreach ($nav_items as $key => $item): ?>
        <a href="<?= BASE_URL ?>/?page=<?= $key ?>"
           class="pp-nav-link <?= $current_page === $key ? 'active' : '' ?>">
            <i class="bi <?= $item['icon'] ?>"></i>
            <span><?= $item['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>

    <hr class="pp-divider">

    <!-- Instructor badge -->
    <div class="pp-instructor-badge">
        <div class="pp-avatar"><i class="bi bi-person-fill"></i></div>
        <div>
            <div class="pp-instructor-name">Instructor</div>
            <div class="pp-instructor-role">Administrator</div>
        </div>
    </div>
</div>

<!-- ── Main Content Wrapper ──────────────────────────────────────────────── -->
<div class="pp-main">
    <!-- Top bar -->
    <header class="pp-topbar">
        <div class="pp-topbar-title">
            <i class="bi <?= $nav_items[$current_page]['icon'] ?? 'bi-grid' ?>"></i>
            <?= $nav_items[$current_page]['label'] ?? ucfirst($current_page) ?>
        </div>
        <div class="pp-topbar-actions">
            <span class="badge pp-version-badge">v<?= APP_VERSION ?></span>
            <button class="btn btn-sm pp-btn-outline" title="Settings">
                <i class="bi bi-gear-fill"></i>
            </button>
        </div>
    </header>

    <!-- Page content injected here -->
    <main class="pp-content">
