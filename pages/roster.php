<?php
/**
 * pages/roster.php — Student Roster Management
 * InstructorEngagementPlatform | iep_db
 *
 * Queries:
 *   - All courses for filter dropdown
 *   - Students joined to roster_entries + courses
 *   - Live search and course filter via GET params
 *   - Attendance summary per student from student_attendance_metrics view
 */

// ── Handle POST: Add Student ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_student') {
    try {
        $student_id = db_execute(
            "INSERT INTO students
                (eagle_id, last_name, first_name, middle_name, preferred_first_name, email, major, campus)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                last_name            = VALUES(last_name),
                first_name           = VALUES(first_name),
                middle_name          = VALUES(middle_name),
                preferred_first_name = VALUES(preferred_first_name),
                email                = VALUES(email),
                major                = VALUES(major),
                campus               = VALUES(campus)",
            [
                trim($_POST['eagle_id']),
                trim($_POST['last_name']),
                trim($_POST['first_name']),
                trim($_POST['middle_name'])          ?: null,
                trim($_POST['preferred_first_name']) ?: null,
                trim($_POST['email']),
                trim($_POST['major'])                ?: null,
                trim($_POST['campus'])               ?: null,
            ]
        );

        // Enroll in course if selected
        if (!empty($_POST['course_id'])) {
            $row = db_query(
                "SELECT id FROM students WHERE eagle_id = ?",
                [trim($_POST['eagle_id'])]
            );
            $sid = $row[0]['id'] ?? $student_id;
            db_execute(
                "INSERT IGNORE INTO roster_entries (student_id, course_id, registered_late)
                 VALUES (?, ?, ?)",
                [
                    $sid,
                    (int)$_POST['course_id'],
                    !empty($_POST['registered_late']) ? $_POST['registered_late'] : null,
                ]
            );
        }

        header("Location: " . BASE_URL . "/?page=roster&added=1");
        exit;

    } catch (Exception $e) {
        $post_error = 'Could not add student: ' . $e->getMessage();
    }
}

// ── Filters from GET params ───────────────────────────────────────────────
$search    = isset($_GET['search'])    ? trim($_GET['search'])   : '';
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// ── Load all courses for the filter dropdown ──────────────────────────────
$courses = db_query(
    "SELECT id, crn, subject, course_number, section, term, year
     FROM courses
     ORDER BY year DESC, term, course_number, section"
);

// ── Main roster query ─────────────────────────────────────────────────────
$sql = "
    SELECT
        s.id,
        s.eagle_id,
        s.last_name,
        s.first_name,
        s.preferred_first_name,
        s.middle_name,
        s.email,
        s.major,
        s.campus,
        c.id            AS course_id,
        c.crn,
        c.subject,
        c.course_number,
        c.section,
        c.term,
        c.year,
        re.registered_late,
        re.attendance_status,
        COALESCE(m.total_classes,  0)    AS total_classes,
        COALESCE(m.present_count,  0)    AS present_count,
        COALESCE(m.absent_count,   0)    AS absent_count,
        COALESCE(m.attendance_pct, NULL) AS attendance_pct
    FROM students s
    JOIN roster_entries  re ON s.id  = re.student_id
    JOIN courses          c  ON c.id  = re.course_id
    LEFT JOIN student_attendance_metrics m
           ON m.eagle_id = s.eagle_id AND m.crn = c.crn
    WHERE 1=1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        s.last_name               LIKE ?
        OR s.first_name           LIKE ?
        OR s.preferred_first_name LIKE ?
        OR s.email                LIKE ?
        OR s.eagle_id             LIKE ?
    )";
    $t = "%{$search}%";
    $params = array_merge($params, [$t, $t, $t, $t, $t]);
}

if ($course_id > 0) {
    $sql .= " AND c.id = ?";
    $params[] = $course_id;
}

$sql .= " ORDER BY s.last_name, s.first_name";

$students = db_query($sql, $params);
$total    = count($students);
?>

<!-- ── Success / Error Alerts ────────────────────────────────────────────── -->
<?php if (isset($_GET['added'])): ?>
<div class="alert alert-success d-flex align-items-center gap-2 mb-3"
     style="background:rgba(62,207,142,0.1); border-color:var(--pp-success); color:var(--pp-success); border-radius:var(--pp-radius);">
    <i class="bi bi-check-circle-fill"></i> Student added and enrolled successfully.
</div>
<?php endif; ?>
<?php if (isset($post_error)): ?>
<div class="alert d-flex align-items-center gap-2 mb-3"
     style="background:rgba(247,80,79,0.1); border-color:var(--pp-danger); color:var(--pp-danger); border-radius:var(--pp-radius);">
    <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($post_error) ?>
</div>
<?php endif; ?>

<!-- ── Page Header ───────────────────────────────────────────────────────── -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="pp-section-title" style="margin-bottom:0;">
        Student <span>Roster</span>
        <span class="pp-badge pp-badge-blue ms-2"
              style="font-size:0.75rem; vertical-align:middle;">
            <?= $total ?> student<?= $total !== 1 ? 's' : '' ?>
        </span>
    </div>
    <button class="pp-btn pp-btn-primary"
            data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="bi bi-person-plus-fill"></i> Add Student
    </button>
</div>

<!-- ── Filter Bar ────────────────────────────────────────────────────────── -->
<form method="GET" action="<?= BASE_URL ?>/"
      class="pp-card mb-3 d-flex gap-2 flex-wrap align-items-center">
    <input type="hidden" name="page" value="roster">

    <input type="text"
           name="search"
           value="<?= htmlspecialchars($search) ?>"
           class="form-control form-control-sm"
           placeholder="Search name, email, Eagle ID..."
           style="background:var(--pp-surface-2);border-color:var(--pp-border);
                  color:var(--pp-text);max-width:260px;">

    <select name="course_id"
            class="form-select form-select-sm"
            style="background:var(--pp-surface-2);border-color:var(--pp-border);
                   color:var(--pp-text);max-width:230px;">
        <option value="0">All Courses</option>
        <?php foreach ($courses as $c): ?>
        <option value="<?= $c['id'] ?>"
                <?= $course_id === (int)$c['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars(
                $c['subject'] . $c['course_number'] . $c['section'] .
                ' — ' . $c['term'] . ' ' . $c['year']
            ) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="pp-btn pp-btn-primary">
        <i class="bi bi-search"></i> Search
    </button>

    <?php if ($search !== '' || $course_id > 0): ?>
    <a href="<?= BASE_URL ?>/?page=roster" class="pp-btn pp-btn-secondary">
        <i class="bi bi-x-lg"></i> Clear
    </a>
    <?php endif; ?>
</form>

<!-- ── Roster Table ──────────────────────────────────────────────────────── -->
<div class="pp-card">
    <table class="pp-table">
        <thead>
            <tr>
                <th>Eagle ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Major</th>
                <th>Course</th>
                <th>Campus</th>
                <th>Attendance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($total === 0): ?>
            <tr>
                <td colspan="8" class="text-muted-pp text-center" style="padding:2.5rem;">
                    <i class="bi bi-person-lines-fill"
                       style="font-size:2rem; display:block; margin-bottom:0.5rem;
                              color:var(--pp-accent);"></i>
                    <?= ($search !== '' || $course_id > 0)
                        ? 'No students match your search.'
                        : 'Roster is empty — add students or check your database connection.' ?>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <!-- Eagle ID -->
                <td>
                    <span style="font-family:monospace; font-size:0.8rem;
                                 color:var(--pp-text-muted);">
                        <?= htmlspecialchars($s['eagle_id']) ?>
                    </span>
                </td>

                <!-- Name — preferred first shown, legal name below if different -->
                <td>
                    <div style="font-weight:500; color:var(--pp-text);">
                        <?= htmlspecialchars($s['last_name']) ?>,
                        <?= htmlspecialchars($s['preferred_first_name'] ?: $s['first_name']) ?>
                    </div>
                    <?php if (
                        $s['preferred_first_name'] &&
                        $s['preferred_first_name'] !== $s['first_name']
                    ): ?>
                    <div style="font-size:0.7rem; color:var(--pp-text-muted);">
                        Legal: <?= htmlspecialchars($s['first_name']) ?>
                    </div>
                    <?php endif; ?>
                </td>

                <!-- Email -->
                <td>
                    <a href="mailto:<?= htmlspecialchars($s['email']) ?>"
                       style="color:var(--pp-accent); font-size:0.82rem; text-decoration:none;">
                        <?= htmlspecialchars($s['email']) ?>
                    </a>
                </td>

                <!-- Major -->
                <td style="font-size:0.82rem;">
                    <?= htmlspecialchars($s['major'] ?: '—') ?>
                </td>

                <!-- Course badge -->
                <td>
                    <span class="pp-badge pp-badge-blue">
                        <?= htmlspecialchars(
                            $s['subject'] . $s['course_number'] . $s['section']
                        ) ?>
                    </span>
                    <div style="font-size:0.7rem; color:var(--pp-text-muted); margin-top:2px;">
                        <?= htmlspecialchars($s['term'] . ' ' . $s['year']) ?>
                    </div>
                </td>

                <!-- Campus badge -->
                <td>
                    <?php $isArmstrong = str_contains((string)$s['campus'], 'Armstrong'); ?>
                    <span class="pp-badge <?= $isArmstrong ? 'pp-badge-orange' : 'pp-badge-green' ?>">
                        <?= $isArmstrong ? 'Armstrong' : 'Statesboro' ?>
                    </span>
                </td>

                <!-- Attendance progress bar -->
                <td>
                    <?php if ($s['total_classes'] > 0): ?>
                    <div style="min-width:90px;">
                        <div class="d-flex justify-content-between"
                             style="font-size:0.72rem; margin-bottom:3px;">
                            <span style="color:var(--pp-text);">
                                <?= number_format((float)$s['attendance_pct'], 1) ?>%
                            </span>
                            <span style="color:var(--pp-text-muted);">
                                <?= $s['present_count'] ?>/<?= $s['total_classes'] ?>
                            </span>
                        </div>
                        <div class="pp-progress">
                            <div class="pp-progress-bar"
                                 style="width:<?= $s['attendance_pct'] ?>%;
                                        background:<?= (float)$s['attendance_pct'] >= 80
                                            ? 'var(--pp-success)'
                                            : ((float)$s['attendance_pct'] >= 60
                                                ? 'var(--pp-warning)'
                                                : 'var(--pp-danger)') ?>;">
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <span style="font-size:0.75rem; color:var(--pp-text-muted);">No records</span>
                    <?php endif; ?>
                </td>

                <!-- Action buttons -->
                <td>
                    <div class="d-flex gap-1">
                        <a href="<?= BASE_URL ?>/?page=profile&id=<?= $s['id'] ?>"
                           class="pp-btn pp-btn-secondary"
                           style="padding:3px 8px; font-size:0.75rem;"
                           title="View Profile">
                            <i class="bi bi-person-fill"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/?page=attendance&student_id=<?= $s['id'] ?>"
                           class="pp-btn pp-btn-secondary"
                           style="padding:3px 8px; font-size:0.75rem;"
                           title="View Attendance">
                            <i class="bi bi-calendar-check-fill"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ── Summary Cards ─────────────────────────────────────────────────────── -->
<?php if ($total > 0):
    $majors   = array_count_values(array_column($students, 'major'));
    arsort($majors);
    $campuses = array_count_values(array_map(function($s) {
        return str_contains((string)$s['campus'], 'Armstrong') ? 'Armstrong' : 'Statesboro';
    }, $students));
?>
<div class="row g-3 mt-1">
    <div class="col-12 col-md-6">
        <div class="pp-card">
            <div class="pp-card-title">Majors Breakdown</div>
            <?php foreach ($majors as $major => $count): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.82rem;">
                    <?= htmlspecialchars($major ?: 'Undeclared') ?>
                </span>
                <span class="pp-badge pp-badge-blue"><?= $count ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="pp-card">
            <div class="pp-card-title">Campus Breakdown</div>
            <?php foreach ($campuses as $campus => $count): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.82rem;"><?= htmlspecialchars($campus) ?></span>
                <span class="pp-badge <?= $campus === 'Armstrong'
                    ? 'pp-badge-orange' : 'pp-badge-green' ?>">
                    <?= $count ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── Add Student Modal ──────────────────────────────────────────────────── -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content"
             style="background:var(--pp-surface);
                    border:1px solid var(--pp-border);
                    border-radius:var(--pp-radius);">
            <div class="modal-header" style="border-color:var(--pp-border);">
                <h5 class="modal-title"
                    style="font-family:var(--font-display); font-weight:700;
                           color:var(--pp-text);">
                    <i class="bi bi-person-plus-fill text-accent"></i> Add Student
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?= BASE_URL ?>/?page=roster">
                    <input type="hidden" name="action" value="add_student">
                    <div class="row g-3">
                        <?php
                        // Field definitions for DRY form rendering
                        $fields = [
                            ['name'=>'eagle_id',            'label'=>'Eagle ID *',           'type'=>'text',  'required'=>true,  'col'=>4],
                            ['name'=>'last_name',            'label'=>'Last Name *',           'type'=>'text',  'required'=>true,  'col'=>4],
                            ['name'=>'first_name',           'label'=>'First Name *',          'type'=>'text',  'required'=>true,  'col'=>4],
                            ['name'=>'preferred_first_name', 'label'=>'Preferred First Name',  'type'=>'text',  'required'=>false, 'col'=>4],
                            ['name'=>'middle_name',          'label'=>'Middle Name',           'type'=>'text',  'required'=>false, 'col'=>4],
                            ['name'=>'email',                'label'=>'Email *',               'type'=>'email', 'required'=>true,  'col'=>4],
                            ['name'=>'major',                'label'=>'Major',                 'type'=>'text',  'required'=>false, 'col'=>6],
                        ];
                        foreach ($fields as $f): ?>
                        <div class="col-md-<?= $f['col'] ?>">
                            <label class="form-label"
                                   style="font-size:0.78rem; color:var(--pp-text-muted);">
                                <?= $f['label'] ?>
                            </label>
                            <input type="<?= $f['type'] ?>"
                                   name="<?= $f['name'] ?>"
                                   <?= $f['required'] ? 'required' : '' ?>
                                   class="form-control form-control-sm"
                                   style="background:var(--pp-surface-2);
                                          border-color:var(--pp-border);
                                          color:var(--pp-text);">
                        </div>
                        <?php endforeach; ?>

                        <div class="col-md-6">
                            <label class="form-label"
                                   style="font-size:0.78rem; color:var(--pp-text-muted);">
                                Campus
                            </label>
                            <select name="campus" class="form-select form-select-sm"
                                    style="background:var(--pp-surface-2);
                                           border-color:var(--pp-border);
                                           color:var(--pp-text);">
                                <option value="Statesboro Campus">Statesboro Campus</option>
                                <option value="Armstrong Campus">Armstrong Campus</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"
                                   style="font-size:0.78rem; color:var(--pp-text-muted);">
                                Enroll in Course
                            </label>
                            <select name="course_id" class="form-select form-select-sm"
                                    style="background:var(--pp-surface-2);
                                           border-color:var(--pp-border);
                                           color:var(--pp-text);">
                                <option value="">— Select Course —</option>
                                <?php foreach ($courses as $c): ?>
                                <option value="<?= $c['id'] ?>">
                                    <?= htmlspecialchars(
                                        $c['subject'] . $c['course_number'] . $c['section'] .
                                        ' — ' . $c['term'] . ' ' . $c['year']
                                    ) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label"
                                   style="font-size:0.78rem; color:var(--pp-text-muted);">
                                Registered Late Date
                            </label>
                            <input type="date" name="registered_late"
                                   class="form-control form-control-sm"
                                   style="background:var(--pp-surface-2);
                                          border-color:var(--pp-border);
                                          color:var(--pp-text);">
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2 justify-content-end">
                        <button type="button" class="pp-btn pp-btn-secondary"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="pp-btn pp-btn-primary">
                            <i class="bi bi-person-plus-fill"></i> Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>