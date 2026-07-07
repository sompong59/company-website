<?php $page = $_GET['page'] ?? 'home'; ?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? setting('site_name')) ?> | <?= e(setting('site_name')) ?></title>
<meta name="description" content="<?= e(setting('site_description')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<style>:root{--primary:<?= e(setting('primary_color','#c8102e')) ?>;--secondary:<?= e(setting('secondary_color','#1a3d5c')) ?>;}</style>
</head>
<body>

<!-- Top bar -->
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-info">
      <span><i class="fa-solid fa-phone"></i> <?= e(setting('contact_phone')) ?></span>
      <span><i class="fa-solid fa-envelope"></i> <?= e(setting('contact_email')) ?></span>
    </div>
    <div class="topbar-social">
      <?php if(setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
      <?php if(setting('youtube')): ?><a href="<?= e(setting('youtube')) ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
      <?php if(setting('whatsapp')): ?><a href="https://wa.me/<?= e(setting('whatsapp')) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a><?php endif; ?>
    </div>
  </div>
</div>

<!-- Navigation -->
<header class="navbar">
  <div class="container navbar-inner">
    <a href="<?= url() ?>" class="brand">
      <div class="brand-icon"><i class="fa-solid fa-helmet-safety"></i></div>
      <div class="brand-text">
        <div class="brand-name"><?= e(setting('site_name')) ?></div>
        <div class="brand-tagline"><?= e(setting('site_tagline')) ?></div>
      </div>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
    <nav class="nav-menu" id="navMenu">
      <a href="<?= url() ?>" class="<?= $page==='home'?'active':'' ?>">ໜ້າຫຼັກ</a>
      <a href="<?= url('?page=about') ?>" class="<?= $page==='about'?'active':'' ?>">ກ່ຽວກັບເຮົາ</a>
      <a href="<?= url('?page=services') ?>" class="<?= $page==='services'?'active':'' ?>">ບໍລິການ</a>
      <a href="<?= url('?page=projects') ?>" class="<?= $page==='projects'?'active':'' ?>">ໂຄງການ</a>
      <a href="<?= url('?page=news') ?>" class="<?= $page==='news'||$page==='news-detail'?'active':'' ?>">ຂ່າວສານ</a>
      <a href="<?= url('?page=contact') ?>" class="<?= $page==='contact'?'active':'' ?>">ຕິດຕໍ່</a>
    </nav>
  </div>
</header>
<main>
