# InstructorEngagementPlatform — Claude Code Guide

## Project Purpose

A PHP 8+ web-based instructor command center for managing students, attendance, projects, and classroom engagement activities. Built for a real Georgia Southern CSCI course (currently CSCI 1302 Section A, Fall 2025).

Designed to integrate with a future Spring Boot REST API and Java/JavaFX desktop applications via a shared MySQL database (`iep_db`) and a custom `projectlauncher://` URI scheme registered on the instructor's machine.

---

## Architecture

### Request Flow
```
Browser → index.php (router) → pages/<page>.php
                ↓
    includes/header.php  (nav sidebar, top bar, CSS/JS imports)
    includes/footer.php  (closing tags, Bootstrap JS)
```

### Key Files

| Path | Role |
|------|------|
| `index.php` | Front-controller router — all requests go through here |
| `config/config.php` | App constants and DB credentials (gitignored) |
| `includes/db.php` | PDO singleton (`DB::connect()`) + helpers (`db_query`, `db_execute`) |
| `includes/header.php` | Global sidebar nav, top bar, `<head>` with all CSS imports |
| `includes/footer.php` | Closing `</div>` and Bootstrap JS bundle |
| `pages/` | One file per page — plain PHP templates |
| `database/01_schema.sql` | All `CREATE TABLE` and `CREATE VIEW` statements — single source of truth |
| `database/02_seed.sql` | Sample data (gitignored — safe for real student records) |
| `assets/css/app.css` | Dark industrial theme using CSS custom properties |

### Architecture Decisions

- **Front-controller router**: `index.php` dispatches via a `$allowed_pages` whitelist. Never create a page that is accessed directly — always add it to the whitelist.
- **PDO singleton**: `includes/db.php` initializes PDO once. Use `db_query()` for SELECT and `db_execute()` for INSERT/UPDATE everywhere. Never instantiate PDO inline in a page file.
- **Database as integration point**: PHP and Spring Boot share the same MySQL database rather than communicating over REST (for now). The `student_attendance_metrics` and `course_summary` views are shared by both the PHP layer and JavaFX ILEP.
- **config.php is gitignored**: DB credentials, `APP_ENV`, `SPRING_API_URL`, and `SPRING_API_KEY` all live in `config/config.php`. There is no `.env` file — constants are defined with `define()`.

---

## Coding Conventions

### PHP
- Full `<?php` tags only — no short tags
- Wrap all DB operations in `try/catch (PDOException $e)`; display user-friendly error messages, not raw stack traces
- `trim()` every `$_POST` value at the top of any form handler
- `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` before echoing any user-supplied data
- Use `ON DUPLICATE KEY UPDATE` for student upserts — students can re-enroll across terms

### SQL
- Parameterized queries with `?` placeholders only — never concatenate user input into SQL
- `db_query(string $sql, array $params): array` — returns array of associative arrays
- `db_execute(string $sql, array $params): int` — returns last insert ID

### CSS / Styling
- Use CSS variables from `assets/css/app.css` — never hardcode hex colors inline
- Key variables: `--pp-accent` (blue), `--pp-accent-2` (orange), `--pp-surface`, `--pp-border`, `--pp-text`, `--pp-success`, `--pp-danger`, `--pp-warning`
- Custom component classes follow the `.pp-*` prefix: `.pp-card`, `.pp-table`, `.pp-badge`, `.pp-btn`, `.pp-progress`
- Bootstrap 5.3 grid and spacing utilities for layout; `.pp-*` classes for visual styling

### JavaScript
- Keep JS minimal; page-specific inline `<script>` blocks at the bottom of page files are fine
- Shared utilities go in `assets/js/app.js` (currently empty)

---

## Debugging

1. **PHP errors not showing**: Check `APP_ENV` in `config/config.php`. Development mode enables `display_errors`; flip to `production` to suppress.
2. **DB connection failure**: `DB::connect()` throws `PDOException`. In dev mode the catch block prints the message. Verify `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` constants are correct.
3. **Query returning wrong data**: Temporarily add `var_dump($params)` before the `db_query()` call, check the values, then remove before committing.
4. **Page returning 404 / redirecting to home**: The page name is not in `$allowed_pages` in `index.php`. Add it.
5. **Attendance metrics missing**: The `student_attendance_metrics` view must exist. Re-run `database/01_schema.sql` against `iep_db` if the view is missing.
6. **JavaFX / launcher not opening**: The `projectlauncher://` URI scheme must be registered in the OS. See `pages/launcher.php` for setup instructions.

---

## Adding a New Page

1. Create `pages/newpage.php`
2. Add `'newpage'` to `$allowed_pages` in `index.php`
3. Add a nav `<li>` in `includes/header.php` — copy an existing entry and update the `href`, Bootstrap Icon class, and label
4. Query the DB with `db_query()` / `db_execute()` from `includes/db.php`
5. Use `.pp-card` for content sections, `.pp-table` for tables, `.pp-badge` for status chips — match the visual style of `pages/roster.php`

## Adding a New Database Table

1. Add `CREATE TABLE IF NOT EXISTS` to `database/01_schema.sql` — keep it the single source of truth
2. Add foreign keys with `ON DELETE CASCADE` and UNIQUE constraints to prevent duplicates
3. Add representative seed rows to `database/02_seed.sql`
4. If the table contributes to attendance or course stats, update the `student_attendance_metrics` or `course_summary` views in `01_schema.sql`

---

## Implementation Status

| Area | Status |
|------|--------|
| Router, DB layer, header/footer | Complete |
| Home page | Complete (stat cards show `—` — no live queries yet) |
| Roster (student CRUD, search, filter) | Complete |
| Activities UI, Launcher UI | Complete (UI only) |
| Dashboard | UI only — no DB queries wired |
| Attendance | UI only — schema ready, form handler not implemented |
| Projects | UI only — no DB queries wired |
| `pages/profile.php` | Not created |
| `pages/404.php` | Not created (referenced in router) |
| `assets/js/app.js` | Not created (referenced in footer) |
| `models/` | Empty — future PHP OOP model classes |
| `api/` | Empty — future REST endpoints |

---

## Integration Notes

- **Spring API**: Set `SPRING_API_URL` and `SPRING_API_KEY` in `config/config.php` when the Spring Boot backend is ready. The dashboard shows a warning badge if `SPRING_API_URL` is empty.
- **JavaFX / ILEP**: Reads from the same `iep_db` MySQL database. The `student_attendance_metrics` view is the shared contract — do not rename or drop its columns.
- **Seed data**: `database/02_seed.sql` is gitignored because it contains real student Eagle IDs and names. Never commit it.
- **Credentials**: `config/config.php` is gitignored. Each developer maintains their own local copy. Do not commit DB passwords.
