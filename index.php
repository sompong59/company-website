<?php
require_once __DIR__ . '/config.php';

$page = $_GET['page'] ?? 'home';
$allowed = ['home','about','services','projects','project-detail','news','news-detail','contact','privacy','terms'];
if (!in_array($page, $allowed)) $page = 'home';

$file = SITE_ROOT . '/pages/' . $page . '.php';
if (!file_exists($file)) $file = SITE_ROOT . '/pages/home.php';

require SITE_ROOT . '/includes/header.php';
require $file;
require SITE_ROOT . '/includes/footer.php';
