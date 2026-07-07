<?php $team = db()->query("SELECT * FROM team ORDER BY sort_order")->fetchAll(); ?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1>ກ່ຽວກັບພວກເຮົາ</h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> ກ່ຽວກັບເຮົາ</div>
  </div>
</section>

<section class="section">
  <div class="container two-col">
    <div class="col-img">
      <div class="about-img-wrap">
        <img src="<?= asset('images/about.svg') ?>" alt="About">
        <div class="exp-badge"><span class="num"><?= e(setting('stats_years')) ?>+</span><span>ປີ ປະສົບການ</span></div>
      </div>
    </div>
    <div class="col-text">
      <div class="section-tag">ບໍລິສັດຂອງເຮົາ</div>
      <h2 class="section-title"><?= e(setting('site_name')) ?></h2>
      <p><?= nl2br(e(setting('about_content'))) ?></p>
    </div>
  </div>
</section>

<section class="section bg-light">
  <div class="container vm-grid">
    <div class="vm-card">
      <div class="vm-icon"><i class="fa-solid fa-eye"></i></div>
      <h3>ວິໄສທັດ</h3>
      <p><?= e(setting('vision')) ?></p>
    </div>
    <div class="vm-card">
      <div class="vm-icon"><i class="fa-solid fa-bullseye"></i></div>
      <h3>ພັນທະກິດ</h3>
      <p><?= e(setting('mission')) ?></p>
    </div>
    <div class="vm-card">
      <div class="vm-icon"><i class="fa-solid fa-heart"></i></div>
      <h3>ຄຸນຄ່າ</h3>
      <p>ຄຸນນະພາບ · ຄວາມປອດໄພ · ຄວາມຊື່ສັດ · ຄວາມຮັບຜິດຊອບຕໍ່ສັງຄົມ</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ທີມງານ</div>
      <h2 class="section-title">ຜູ້ບໍລິຫານຂອງເຮົາ</h2>
    </div>
    <div class="team-grid">
      <?php foreach($team as $t): ?>
        <div class="team-card">
          <div class="team-img"><i class="fa-solid fa-user"></i></div>
          <div class="team-body">
            <h4><?= e($t['name']) ?></h4>
            <div class="team-pos"><?= e($t['position']) ?></div>
            <p><?= e($t['bio']) ?></p>
            <div class="team-social">
              <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="#"><i class="fa-solid fa-envelope"></i></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
