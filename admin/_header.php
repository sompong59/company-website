<?php
require_once __DIR__ . '/../config.php';
require_login();
$user = current_user();
$current = basename($_SERVER['SCRIPT_NAME'], '.php');
$flash = flash();
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($adminTitle ?? 'CMS') ?> | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="admin-wrap">
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <div class="sb-logo"><i class="fa-solid fa-helmet-safety"></i></div>
      <div>
        <div class="sb-title">CMS Panel</div>
        <div class="sb-sub"><?= e(setting('site_name')) ?></div>
      </div>
    </div>
    <nav class="sb-menu">
      <a href="dashboard.php" class="<?= $current==='dashboard'?'active':'' ?>"><i class="fa-solid fa-gauge-high"></i> ໜ້າຫຼັກ</a>
      <div class="sb-heading">ຈັດການເນື້ອຫາ</div>
      <a href="sliders.php" class="<?= $current==='sliders'?'active':'' ?>"><i class="fa-solid fa-images"></i> ສະໄລ້ໜ້າຫຼັກ</a>
      <a href="services.php" class="<?= $current==='services'?'active':'' ?>"><i class="fa-solid fa-briefcase"></i> ບໍລິການ</a>
      <a href="projects.php" class="<?= $current==='projects'?'active':'' ?>"><i class="fa-solid fa-building"></i> ໂຄງການ</a>
      <a href="news.php" class="<?= $current==='news'?'active':'' ?>"><i class="fa-solid fa-newspaper"></i> ຂ່າວສານ</a>
      <a href="team.php" class="<?= $current==='team'?'active':'' ?>"><i class="fa-solid fa-users"></i> ທີມງານ</a>
      <a href="testimonials.php" class="<?= $current==='testimonials'?'active':'' ?>"><i class="fa-solid fa-comment-dots"></i> ຄຳຮັບຮອງ</a>
      <a href="partners.php" class="<?= $current==='partners'?'active':'' ?>"><i class="fa-solid fa-handshake"></i> ຄູ່ຮ່ວມງານ</a>
      <a href="pages.php" class="<?= $current==='pages'?'active':'' ?>"><i class="fa-solid fa-file-lines"></i> ໜ້າ static</a>
      <div class="sb-heading">ການສື່ສານ</div>
      <a href="messages.php" class="<?= $current==='messages'?'active':'' ?>"><i class="fa-solid fa-envelope"></i> ຂໍ້ຄວາມ
        <?php $c = db()->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn(); if($c): ?><span class="badge"><?= $c ?></span><?php endif; ?>
      </a>
      <div class="sb-heading">ຕັ້ງຄ່າ</div>
      <a href="settings.php" class="<?= $current==='settings'?'active':'' ?>"><i class="fa-solid fa-gear"></i> ຕັ້ງຄ່າທົ່ວໄປ</a>
      <a href="users.php" class="<?= $current==='users'?'active':'' ?>"><i class="fa-solid fa-user-shield"></i> ຜູ້ໃຊ້</a>
      <a href="<?= url() ?>" target="_blank"><i class="fa-solid fa-globe"></i> ເບິ່ງເວັບໄຊ</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> ອອກຈາກລະບົບ</a>
    </nav>
  </aside>
  <div class="main-content">
    <header class="topnav">
      <button class="sb-toggle" id="sbToggle"><i class="fa-solid fa-bars"></i></button>
      <h1 class="page-title"><?= e($adminTitle ?? '') ?></h1>
      <div class="user-info">
        <span class="hello">ສະບາຍດີ, <?= e($user['fullname']) ?></span>
        <div class="avatar-sm"><i class="fa-solid fa-user"></i></div>
      </div>
    </header>
    <div class="content">
    <?php if($flash): ?><div class="flash flash-<?= e($flash['type']) ?>"><i class="fa-solid fa-<?= $flash['type']==='error'?'triangle-exclamation':'check-circle' ?>"></i> <?= e($flash['msg']) ?></div><?php endif; ?>
