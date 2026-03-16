# ProjectPortfolio
**Instructor Engagement Platform** — PHP Web + JavaFX Desktop + Spring REST

---

## Project Structure

```
ProjectPortfolio/
├── index.php                  ← Front-controller router
├── config/
│   └── config.php             ← DB, env, Spring API, Launcher settings
├── includes/
│   ├── header.php             ← Shared nav/head (Bootstrap 5.3 + Bootstrap Icons)
│   ├── footer.php             ← Shared closing tags + JS
│   └── db.php                 ← PDO singleton + db_query() / db_execute() helpers
├── pages/
│   ├── home.php               ← Landing page / quick access hub
│   ├── dashboard.php          ← Instructor command center
│   ├── roster.php             ← Student roster management
│   ├── attendance.php         ← Daily attendance tracker
│   ├── projects.php           ← Student project catalog & presenter
│   ├── profile.php            ← Individual student profile
│   ├── activities.php         ← Activities, games & ILEP bridge
│   ├── launcher.php           ← ProjectLauncher / JavaFX desktop bridge
│   └── 404.php
├── api/                       ← Future PHP REST endpoints (consumed by Spring or JS)
├── models/                    ← Future PHP model classes (mirror Java OOP models)
└── assets/
    ├── css/app.css            ← Custom dark industrial theme (CSS variables)
    └── js/app.js              ← Client-side utilities & Spring API helper
```

## Setup

1. Copy project into your web server root (e.g., `htdocs/ProjectPortfolio`)
2. Create a MySQL database named `project_portfolio`
3. Update `config/config.php` with your DB credentials
4. Browse to `http://localhost/ProjectPortfolio/`

## Tech Stack Roadmap

| Layer | Tech | Status |
|---|---|---|
| Web Frontend | PHP 8+ | ✅ Scaffolded |
| Styling | Bootstrap 5.3 + Custom CSS | ✅ Done |
| Database | MySQL via PDO | 🔧 Configure credentials |
| OOP Models | Java (existing projects) | 🔜 Integrate |
| Desktop GUI | JavaFX (ILEP + ProjectLauncher) | 🔜 Protocol bridge |
| REST API | Spring Boot | 🔜 Set SPRING_API_URL |

## Java ↔ PHP Integration Options

- **Option A — Shared DB**: Spring/JPA and PHP both read/write the same MySQL database. Simplest.
- **Option B — REST API**: Spring exposes `/api/*` endpoints; PHP calls them via cURL/Guzzle.
- **Option C — Protocol Launcher**: PHP triggers `projectlauncher://` URI to open JavaFX apps on the instructor's machine.
