<?php $services = db()->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order")->fetchAll(); ?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1>ບໍລິການຂອງເຮົາ</h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> ບໍລິການ</div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ບໍລິການທັງໝົດ</div>
      <h2 class="section-title">ບໍລິການດ້ານກໍ່ສ້າງແບບຄົບວົງຈອນ</h2>
    </div>
    <div class="services-grid">
      <?php foreach($services as $s): ?>
        <div class="service-card">
          <div class="service-icon"><i class="<?= e($s['icon']) ?>"></i></div>
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['description']) ?></p>
          <a href="<?= url('?page=contact') ?>" class="service-link">ຂໍໃບສະເໜີລາຄາ <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container cta-inner">
    <div><h2>ຕ້ອງການປຶກສາໂຄງການ?</h2><p>ທີມງານຂອງເຮົາພ້ອມໃຫ້ບໍລິການ</p></div>
    <a href="<?= url('?page=contact') ?>" class="btn btn-white btn-lg">ຕິດຕໍ່ເຮົາ <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</section>
