<?php
/**
 * pages/attendance.php — Attendance Tracking
 * ProjectPortfolio | Instructor Engagement Platform
 */
$today = date('l, F j Y');
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="pp-section-title" style="margin-bottom:0;"><span>Attendance</span></div>
    <span class="pp-badge pp-badge-blue"><i class="bi bi-calendar3"></i> <?= $today ?></span>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="pp-card">
            <div class="pp-card-title">Mark Today's Attendance</div>
            <table class="pp-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Late</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- TODO: Loop over roster, mark attendance per student -->
                    <tr>
                        <td colspan="5" class="text-muted-pp text-center" style="padding:2rem;">
                            Load roster to begin marking attendance.
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-3">
                <button class="pp-btn pp-btn-primary">
                    <i class="bi bi-save2-fill"></i> Save Attendance
                </button>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="pp-card">
            <div class="pp-card-title">Attendance History</div>
            <div style="font-size:0.82rem; color:var(--pp-text-muted); text-align:center; padding:1.5rem 0;">
                <i class="bi bi-clock-history" style="font-size:1.75rem; display:block; margin-bottom:0.5rem; color:var(--pp-accent);"></i>
                Past records will appear here.
            </div>
        </div>
    </div>
</div>
