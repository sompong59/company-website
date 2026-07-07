<?php
// Configuration
session_start();
date_default_timezone_set('Asia/Vientiane');

define('SITE_ROOT', __DIR__);
define('DB_PATH', SITE_ROOT . '/data/cms.db');
define('UPLOAD_PATH', SITE_ROOT . '/assets/uploads');

// Base URL — auto-detect
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
// Trim /admin from script dir if we are in admin
if (substr($scriptDir, -6) === '/admin') $scriptDir = substr($scriptDir, 0, -6);
define('BASE_URL', $protocol . '://' . $host . $scriptDir);

require_once SITE_ROOT . '/includes/db.php';
require_once SITE_ROOT . '/includes/functions.php';

// Auto-install DB if missing
if (!file_exists(DB_PATH)) {
    require_once SITE_ROOT . '/install.php';
}
