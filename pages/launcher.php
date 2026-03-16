<?php
/**
 * pages/launcher.php — ProjectLauncher (JavaFX Desktop Bridge)
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>
<div class="pp-section-title">Project <span>Launcher</span></div>

<!-- Status card -->
<div class="pp-card mb-4" style="border-color:rgba(247,149,79,0.35); background:rgba(247,149,79,0.04);">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-rocket-takeoff-fill" style="font-size:2rem; color:var(--pp-accent-2);"></i>
        <div>
            <div style="font-family:var(--font-display); font-weight:700;">ProjectLauncher Desktop App</div>
            <div style="font-size:0.8rem; color:var(--pp-text-muted);">
                Launches your existing JavaFX <strong>ProjectLauncher</strong> and <strong>ILEP</strong> projects
                from the web interface using a custom protocol handler.
            </div>
        </div>
        <div class="ms-auto d-flex gap-2">
            <span class="pp-badge pp-badge-orange">Desktop Required</span>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Registered apps -->
    <div class="col-12 col-lg-7">
        <div class="pp-card">
            <div class="pp-card-title">Registered Desktop Apps</div>
            <div class="d-flex flex-column gap-2">
                <?php
                // TODO: Pull from DB or config — for now static placeholders
                $apps = [
                    ['name'=>'ILEP',             'desc'=>'Interactive Learning Engagement Platform', 'icon'=>'bi-mortarboard-fill', 'status'=>'registered'],
                    ['name'=>'ProjectLauncher',   'desc'=>'Java project catalog launcher',           'icon'=>'bi-window-stack',      'status'=>'registered'],
                    ['name'=>'Spring API Server', 'desc'=>'Spring Boot REST backend',               'icon'=>'bi-hdd-rack-fill',     'status'=>'pending'],
                ];
                foreach ($apps as $app): ?>
                <div class="d-flex align-items-center gap-3 p-2"
                     style="background:var(--pp-surface-2); border-radius:var(--pp-radius); border:1px solid var(--pp-border);">
                    <div style="font-size:1.4rem; color:var(--pp-accent);">
                        <i class="bi <?= $app['icon'] ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:500; font-size:0.88rem;"><?= $app['name'] ?></div>
                        <div style="font-size:0.75rem; color:var(--pp-text-muted);"><?= $app['desc'] ?></div>
                    </div>
                    <?php if ($app['status'] === 'registered'): ?>
                    <a href="<?= JAVAFX_LAUNCHER_PROTOCOL . strtolower(str_replace(' ', '-', $app['name'])) ?>"
                       class="pp-btn pp-btn-primary" style="font-size:0.78rem;">
                        <i class="bi bi-play-fill"></i> Launch
                    </a>
                    <?php else: ?>
                    <span class="pp-badge pp-badge-orange">Pending</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Integration notes -->
    <div class="col-12 col-lg-5">
        <div class="pp-card h-100">
            <div class="pp-card-title">Integration Guide</div>
            <div style="font-size:0.82rem; color:var(--pp-text-muted); line-height:1.8;">
                <p><strong style="color:var(--pp-text);">1. Custom Protocol</strong><br>
                   Register <code>projectlauncher://</code> as a custom URI scheme in your JavaFX app's installer or OS registry.</p>
                <p><strong style="color:var(--pp-text);">2. Spring Bridge (optional)</strong><br>
                   Set <code>SPRING_API_URL</code> in <code>config/config.php</code> — PHP will relay launch commands to Spring, which spawns the JavaFX process.</p>
                <p><strong style="color:var(--pp-text);">3. Data Sync</strong><br>
                   Share a MySQL database between PHP and Spring/JPA so roster, attendance, and project data stays in sync automatically.</p>
            </div>
        </div>
    </div>
</div>
