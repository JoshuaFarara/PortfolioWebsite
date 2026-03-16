<?php
/**
 * pages/activities.php — Activities & Games (Engagement Tools)
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>
<div class="pp-section-title">Activities <span>&amp; Games</span></div>

<div class="row g-3">
    <?php
    // Placeholder activity modules — tie into your ILEP Java project
    $activities = [
        ['icon'=>'bi-shuffle',          'label'=>'Random Selector',    'desc'=>'Pick a random student for Q&A or activities',       'badge'=>'Ready',   'badge_class'=>'pp-badge-green'],
        ['icon'=>'bi-trophy-fill',      'label'=>'Points & Leaderboard','desc'=>'Award points for participation and projects',      'badge'=>'Ready',   'badge_class'=>'pp-badge-green'],
        ['icon'=>'bi-question-circle-fill','label'=>'Quiz / Poll',      'desc'=>'Live in-class quiz with instant results',          'badge'=>'Planned', 'badge_class'=>'pp-badge-orange'],
        ['icon'=>'bi-grid-3x3-gap-fill','label'=>'Bingo Board',        'desc'=>'Classroom bingo for concept review',               'badge'=>'Planned', 'badge_class'=>'pp-badge-orange'],
        ['icon'=>'bi-alarm-fill',       'label'=>'Timer / Countdown',  'desc'=>'Visible countdown for timed activities',           'badge'=>'Ready',   'badge_class'=>'pp-badge-green'],
        ['icon'=>'bi-chat-dots-fill',   'label'=>'Discussion Prompt',  'desc'=>'Random discussion prompts from a bank',            'badge'=>'Planned', 'badge_class'=>'pp-badge-orange'],
    ];
    foreach ($activities as $a): ?>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="pp-card d-flex flex-column gap-2">
            <div class="d-flex align-items-center justify-content-between">
                <i class="bi <?= $a['icon'] ?>" style="font-size:1.4rem; color:var(--pp-accent);"></i>
                <span class="pp-badge <?= $a['badge_class'] ?>"><?= $a['badge'] ?></span>
            </div>
            <div style="font-family:var(--font-display); font-weight:700; font-size:0.9rem;">
                <?= $a['label'] ?>
            </div>
            <div style="font-size:0.78rem; color:var(--pp-text-muted); flex:1;">
                <?= $a['desc'] ?>
            </div>
            <button class="pp-btn pp-btn-secondary" style="align-self:flex-start; font-size:0.78rem;">
                <i class="bi bi-play-fill"></i> Launch
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ILEP Integration note -->
<div class="pp-card mt-4" style="border-color:rgba(79,142,247,0.3); background:rgba(79,142,247,0.04);">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-filetype-java" style="font-size:2rem; color:var(--pp-accent);"></i>
        <div>
            <div style="font-family:var(--font-display); font-weight:700; font-size:0.9rem;">
                ILEP JavaFX Integration
            </div>
            <div style="font-size:0.78rem; color:var(--pp-text-muted);">
                Your existing ILEP Java project will connect here. Activities will bridge PHP ↔ JavaFX
                via the API layer once <code>SPRING_API_URL</code> is configured.
            </div>
        </div>
        <a href="<?= BASE_URL ?>/?page=launcher" class="pp-btn pp-btn-primary ms-auto" style="white-space:nowrap;">
            <i class="bi bi-rocket-takeoff-fill"></i> Launcher
        </a>
    </div>
</div>
