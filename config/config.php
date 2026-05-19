<?php
/**
 * config.php — Application Configuration
 * ProjectPortfolio | Instructor Engagement Platform
 */

// ─── Environment ────────────────────────────────────────────────────────────
define('APP_NAME', 'InstructorEngagementPlatform');
define('APP_VERSION', '1.0.0');
define('APP_ENV',     'development'); // 'development' | 'production'
$_base_proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_base_path  = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL', $_base_proto . '://' . $_SERVER['HTTP_HOST'] . $_base_path);
unset($_base_proto, $_base_path);

// ─── Database ────────────────────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_NAME',     'iep_db');
define('DB_USER',     'root');
define('DB_PASS',     'Farara123');
define('DB_CHARSET',  'utf8mb4');

// ─── Session ─────────────────────────────────────────────────────────────────
define('SESSION_LIFETIME', 3600); // 1 hour

// ─── Java / Spring Integration (future) ─────────────────────────────────────
// When your Spring REST API is ready, set its base URL here
define('SPRING_API_URL',  '');       // e.g. 'http://localhost:8080/api'
define('SPRING_API_KEY',  '');       // shared secret / bearer token

// ─── JavaFX Launcher Config ──────────────────────────────────────────────────
// Path or protocol for launching the desktop app from the web layer
define('JAVAFX_LAUNCHER_PROTOCOL', 'projectlauncher://');

// ─── Error Reporting ─────────────────────────────────────────────────────────
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
