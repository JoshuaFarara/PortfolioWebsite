<?php
/**
 * pages/projects.php — Student Project Catalog / Presenter
 * ProjectPortfolio | Instructor Engagement Platform
 */
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="pp-section-title" style="margin-bottom:0;">Project <span>Catalog</span></div>
    <div class="d-flex gap-2">
        <button class="pp-btn pp-btn-secondary">
            <i class="bi bi-funnel-fill"></i> Filter
        </button>
        <button class="pp-btn pp-btn-primary">
            <i class="bi bi-plus-lg"></i> Add Project
        </button>
    </div>
</div>

<!-- Filter bar -->
<div class="pp-card mb-3 d-flex gap-2 flex-wrap">
    <input type="text" class="form-control form-control-sm"
           placeholder="Search projects..."
           style="background:var(--pp-surface-2);border-color:var(--pp-border);color:var(--pp-text);max-width:220px;">
    <select class="form-select form-select-sm"
            style="background:var(--pp-surface-2);border-color:var(--pp-border);color:var(--pp-text);max-width:150px;">
        <option>All Students</option>
    </select>
    <select class="form-select form-select-sm"
            style="background:var(--pp-surface-2);border-color:var(--pp-border);color:var(--pp-text);max-width:150px;">
        <option>All Languages</option>
        <option>Java</option>
        <option>PHP</option>
        <option>Python</option>
        <option>JavaScript</option>
    </select>
</div>

<!-- Project grid -->
<div class="row g-3">
    <!-- TODO: Loop over projects from DB -->
    <div class="col-12">
        <div class="pp-card text-center" style="padding:3rem;">
            <i class="bi bi-folder2-open" style="font-size:2.5rem; color:var(--pp-accent); display:block; margin-bottom:0.75rem;"></i>
            <div style="font-family:var(--font-display); font-size:1rem; color:var(--pp-text); margin-bottom:0.25rem;">
                No Projects Yet
            </div>
            <div style="font-size:0.82rem; color:var(--pp-text-muted);">
                Add student projects or sync with your Java backend.
            </div>
        </div>
    </div>
</div>
