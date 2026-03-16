<?php
/**
 * pages/home.php — Landing / Welcome Page
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>

<div class="pp-section-title">
    Welcome back, <span>Instructor</span>
</div>

<!-- Quick-stat row -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['label'=>'Students Enrolled', 'value'=>'—',  'icon'=>'bi-people-fill',         'color'=>'var(--pp-accent)'],
        ['label'=>'Active Projects',   'value'=>'—',  'icon'=>'bi-folder2-open',         'color'=>'var(--pp-accent-2)'],
        ['label'=>'Today\'s Attendance','value'=>'—', 'icon'=>'bi-calendar-check-fill',  'color'=>'var(--pp-success)'],
        ['label'=>'Activities Pending', 'value'=>'—', 'icon'=>'bi-controller',            'color'=>'var(--pp-warning)'],
    ];
    foreach ($stats as $s): ?>
    <div class="col-6 col-lg-3">
        <div class="pp-card position-relative overflow-hidden">
            <div class="pp-card-title"><?= $s['label'] ?></div>
            <div class="pp-stat-value" style="color:<?= $s['color'] ?>"><?= $s['value'] ?></div>
            <i class="bi <?= $s['icon'] ?> pp-stat-icon"></i>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Quick-nav cards -->
<div class="pp-section-title" style="font-size:1rem; margin-bottom:0.75rem;">
    Quick Access
</div>
<div class="row g-3">
    <?php
    $links = [
        ['page'=>'dashboard',  'icon'=>'bi-speedometer2',       'label'=>'Instructor Dashboard', 'desc'=>'Overview of your class activity'],
        ['page'=>'roster',     'icon'=>'bi-people-fill',         'label'=>'Roster Management',    'desc'=>'Add, edit & organize students'],
        ['page'=>'attendance', 'icon'=>'bi-calendar-check-fill', 'label'=>'Attendance',           'desc'=>'Track daily attendance'],
        ['page'=>'projects',   'icon'=>'bi-folder2-open',        'label'=>'Project Catalog',      'desc'=>'Browse & present student projects'],
        ['page'=>'activities', 'icon'=>'bi-controller',          'label'=>'Activities & Games',   'desc'=>'Engagement tools for class'],
        ['page'=>'launcher',   'icon'=>'bi-rocket-takeoff-fill', 'label'=>'Project Launcher',     'desc'=>'Launch JavaFX desktop apps'],
    ];
    foreach ($links as $l): ?>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="<?= BASE_URL ?>/?page=<?= $l['page'] ?>" class="pp-card d-flex align-items-start gap-3 text-decoration-none">
            <div style="font-size:1.5rem; color:var(--pp-accent); flex-shrink:0; margin-top:2px;">
                <i class="bi <?= $l['icon'] ?>"></i>
            </div>
            <div>
                <div style="font-family:var(--font-display); font-weight:700; font-size:0.9rem; color:var(--pp-text);">
                    <?= $l['label'] ?>
                </div>
                <div style="font-size:0.78rem; color:var(--pp-text-muted); margin-top:2px;">
                    <?= $l['desc'] ?>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
