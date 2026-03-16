<?php
/**
 * pages/roster.php — Student Roster Management
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="pp-section-title" style="margin-bottom:0;">Student <span>Roster</span></div>
    <button class="pp-btn pp-btn-primary">
        <i class="bi bi-person-plus-fill"></i> Add Student
    </button>
</div>

<div class="pp-card">
    <div class="d-flex gap-2 mb-3">
        <input type="text" class="form-control form-control-sm"
               placeholder="Search students..."
               style="background:var(--pp-surface-2);border-color:var(--pp-border);color:var(--pp-text);max-width:260px;">
        <select class="form-select form-select-sm"
                style="background:var(--pp-surface-2);border-color:var(--pp-border);color:var(--pp-text);max-width:160px;">
            <option>All Classes</option>
        </select>
    </div>

    <table class="pp-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Class</th>
                <th>Enrolled</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- TODO: db_query('SELECT * FROM students ORDER BY last_name') -->
            <tr>
                <td colspan="6" class="text-muted-pp text-center" style="padding:2.5rem;">
                    <i class="bi bi-person-lines-fill" style="font-size:2rem; display:block; margin-bottom:0.5rem; color:var(--pp-accent);"></i>
                    Roster is empty — add students or connect database.
                </td>
            </tr>
        </tbody>
    </table>
</div>
