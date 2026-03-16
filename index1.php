<?php
/**
 * ProjectPortfolio — Entry Point Router
 * Instructor Engagement Platform
 */

session_start();
require_once 'config/config.php';
require_once 'includes/db.php';

// Simple front-controller router
$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';

// Whitelist of valid pages
$allowed_pages = [
    'home',
    'dashboard',
    'roster',
    'attendance',
    'projects',
    'profile',
    'activities',
    'launcher',
];

if (!in_array($page, $allowed_pages)) {
    $page = '404';
}

$page_file = __DIR__ . "/pages/{$page}.php";

// Load shared header
require_once 'includes/header.php';

// Load page content
if (file_exists($page_file)) {
    require_once $page_file;
} else {
    require_once __DIR__ . '/pages/404.php';
}

// Load shared footer
require_once 'includes/footer.php';
?>
