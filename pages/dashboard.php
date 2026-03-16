<?php
/**
 * pages/dashboard.php — Instructor Dashboard
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>
<div class="pp-section-title">Instructor <span>Dashboard</span></div>

<div class="row g-3">
    <!-- Roster Summary -->
    <div class="col-12 col-lg-8">
        <div class="pp-card">
            <div class="pp-card-title">Class Roster — Recent</div>
            <table class="pp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Projects</th>
                        <th>Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- TODO: Replace with dynamic DB query -->
                    <tr>
                        <td colspan="5" class="text-muted-pp text-center" style="padding:2rem;">
                            <i class="bi bi-database-slash" style="font-size:1.5rem; display:block; margin-bottom:0.5rem;"></i>
                            No students yet — connect your database to load roster data.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Side panel -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-3">
        <!-- Attendance donut placeholder -->
        <div class="pp-card">
            <div class="pp-card-title">Today's Attendance</div>
            <div style="text-align:center; padding:1.5rem 0; color:var(--pp-text-muted); font-size:0.85rem;">
                <i class="bi bi-pie-chart" style="font-size:2.5rem; display:block; margin-bottom:0.5rem; color:var(--pp-accent);"></i>
                Attendance chart will render here
            </div>
        </div>

        <!-- Spring API status -->
        <div class="pp-card">
            <div class="pp-card-title">Java / Spring Integration</div>
            <div class="d-flex align-items-center gap-2" style="font-size:0.82rem;">
                <span style="width:8px;height:8px;border-radius:50%;background:var(--pp-warning);display:inline-block;"></span>
                <span class="text-muted-pp">
                    API endpoint not configured.<br>
                    Set <code>SPRING_API_URL</code> in <code>config/config.php</code>
                </span>
            </div>
        </div>

        <!-- Launcher quick-launch -->
        <div class="pp-card">
            <div class="pp-card-title">Desktop Launcher</div>
            <a href="<?= BASE_URL ?>/?page=launcher" class="pp-btn pp-btn-primary w-100 justify-content-center">
                <i class="bi bi-rocket-takeoff-fill"></i> Open Launcher
            </a>
        </div>
    </div>
</div>
