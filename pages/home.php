<?php
$sliders = db()->query("SELECT * FROM sliders WHERE active=1 ORDER BY sort_order")->fetchAll();
$services = db()->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order LIMIT 6")->fetchAll();
$projects = db()->query("SELECT * FROM projects WHERE featured=1 ORDER BY created_at DESC LIMIT 6")->fetchAll();
$news = db()->query("SELECT * FROM news WHERE published=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
$testimonials = db()->query("SELECT * FROM testimonials WHERE active=1")->fetchAll();
$partners = db()->query("SELECT * FROM partners ORDER BY sort_order")->fetchAll();
?>

<!-- Hero Slider -->
<section class="hero-slider">
  <div class="slides">
    <?php foreach($sliders as $i => $s): ?>
      <div class="slide <?= $i===0?'active':'' ?>" style="background-image: linear-gradient(rgba(26,61,92,0.75), rgba(26,61,92,0.75)), url('<?= $s['image']?upload_url($s['image']):asset('images/hero-bg.svg') ?>');">
        <div class="container slide-content">
          <div class="slide-tag"><i class="fa-solid fa-helmet-safety"></i> <?= e(setting('site_name_en')) ?></div>
          <h1><?= e($s['title']) ?></h1>
          <p><?= e($s['subtitle']) ?></p>
          <?php if($s['button_text']): ?><a href="<?= url($s['button_link']) ?>" class="btn btn-primary btn-lg"><?= e($s['button_text']) ?> <i class="fa-solid fa-arrow-right"></i></a><?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if(count($sliders) > 1): ?>
  <button class="slider-btn prev" onclick="prevSlide()"><i class="fa-solid fa-chevron-left"></i></button>
  <button class="slider-btn next" onclick="nextSlide()"><i class="fa-solid fa-chevron-right"></i></button>
  <div class="slider-dots">
    <?php foreach($sliders as $i => $s): ?><button class="dot <?= $i===0?'active':'' ?>" onclick="goSlide(<?= $i ?>)"></button><?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- Stats -->
<section class="stats-section">
  <div class="container stats-grid">
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-building-circle-check"></i></div><div class="stat-num" data-target="<?= (int)setting('stats_projects') ?>">0</div><div class="stat-label">ໂຄງການສຳເລັດ</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-users"></i></div><div class="stat-num" data-target="<?= (int)setting('stats_clients') ?>">0</div><div class="stat-label">ລູກຄ້າໄວ້ວາງໃຈ</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-user-gear"></i></div><div class="stat-num" data-target="<?= (int)setting('stats_engineers') ?>">0</div><div class="stat-label">ວິສະວະກອນ</div></div>
    <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-award"></i></div><div class="stat-num" data-target="<?= (int)setting('stats_years') ?>">0</div><div class="stat-label">ປີແຫ່ງປະສົບການ</div></div>
  </div>
</section>

<!-- About -->
<section class="section about-preview">
  <div class="container">
    <div class="two-col">
      <div class="col-img">
        <div class="about-img-wrap">
          <img src="<?= asset('images/about.svg') ?>" alt="ກ່ຽວກັບເຮົາ">
          <div class="exp-badge"><span class="num"><?= e(setting('stats_years')) ?>+</span><span>ປີ ປະສົບການ</span></div>
        </div>
      </div>
      <div class="col-text">
        <div class="section-tag">ກ່ຽວກັບພວກເຮົາ</div>
        <h2 class="section-title">ຜູ້ນຳດ້ານກໍ່ສ້າງໃນ ສ.ປ.ປ ລາວ</h2>
        <p class="lead"><?= e(setting('about_short')) ?></p>
        <div class="features-list">
          <div class="feat"><i class="fa-solid fa-check-circle"></i><div><strong>ວິສະວະກອນມືອາຊີບ</strong><span>ທີມງານທີ່ມີໃບອະນຸຍາດ ແລະ ປະສົບການ</span></div></div>
          <div class="feat"><i class="fa-solid fa-check-circle"></i><div><strong>ວັດຖຸດິບຄຸນນະພາບ</strong><span>ໃຊ້ວັດຖຸດິບຈາກແຫຼ່ງທີ່ໄດ້ມາດຕະຖານ</span></div></div>
          <div class="feat"><i class="fa-solid fa-check-circle"></i><div><strong>ສົ່ງມອບຕົງເວລາ</strong><span>ໝັ້ນໃຈໃນການບໍລິຫານໂຄງການ</span></div></div>
        </div>
        <a href="<?= url('?page=about') ?>" class="btn btn-primary">ອ່ານເພີ່ມ <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section services-section bg-light">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ບໍລິການຂອງເຮົາ</div>
      <h2 class="section-title">ບໍລິການທີ່ຄົບຖ້ວນ</h2>
      <p class="section-sub">ພວກເຮົາໃຫ້ບໍລິການດ້ານກໍ່ສ້າງແບບຄົບວົງຈອນ</p>
    </div>
    <div class="services-grid">
      <?php foreach($services as $s): ?>
        <div class="service-card">
          <div class="service-icon"><i class="<?= e($s['icon']) ?>"></i></div>
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['short_desc']) ?></p>
          <a href="<?= url('?page=services') ?>" class="service-link">ອ່ານເພີ່ມ <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Projects -->
<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ຜົນງານຂອງເຮົາ</div>
      <h2 class="section-title">ໂຄງການເດັ່ນ</h2>
      <p class="section-sub">ຕົວຢ່າງໂຄງການທີ່ພວກເຮົາໄດ້ສ້າງສັນ</p>
    </div>
    <div class="projects-grid">
      <?php foreach($projects as $p): ?>
        <div class="project-card">
          <div class="project-img" style="background-image: url('<?= $p['image']?upload_url($p['image']):asset('images/project-placeholder.svg') ?>')">
            <div class="project-overlay">
              <a href="<?= url('?page=project-detail&id='.$p['id']) ?>" class="project-link"><i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <span class="project-badge"><?= e($p['category']) ?></span>
          </div>
          <div class="project-info">
            <div class="project-meta"><i class="fa-solid fa-location-dot"></i> <?= e($p['location']) ?> · <?= e($p['year']) ?></div>
            <h3><?= e($p['title']) ?></h3>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="center-btn"><a href="<?= url('?page=projects') ?>" class="btn btn-outline">ເບິ່ງທັງໝົດ <i class="fa-solid fa-arrow-right"></i></a></div>
  </div>
</section>

<!-- Why Us -->
<section class="section why-us">
  <div class="container">
    <div class="section-header center light">
      <div class="section-tag">ຈຸດເດັ່ນ</div>
      <h2 class="section-title">ເປັນຫຍັງຈຶ່ງເລືອກເຮົາ</h2>
    </div>
    <div class="why-grid">
      <div class="why-item"><i class="fa-solid fa-shield-halved"></i><h4>ຄວາມປອດໄພສູງ</h4><p>ມາດຕະຖານຄວາມປອດໄພລະດັບສາກົນໃນທຸກໂຄງການ</p></div>
      <div class="why-item"><i class="fa-solid fa-medal"></i><h4>ຄຸນນະພາບເປັນເລີດ</h4><p>ຮັບປະກັນຄຸນນະພາບໃນທຸກຂັ້ນຕອນຂອງການກໍ່ສ້າງ</p></div>
      <div class="why-item"><i class="fa-solid fa-clock"></i><h4>ສົ່ງຕົງເວລາ</h4><p>ບໍລິຫານໂຄງການໃຫ້ສຳເລັດຕາມກຳນົດ</p></div>
      <div class="why-item"><i class="fa-solid fa-hand-holding-dollar"></i><h4>ລາຄາເປັນທຳ</h4><p>ລາຄາທີ່ໂປ່ງໃສ ບໍ່ມີຄ່າໃຊ້ຈ່າຍແອບແຝງ</p></div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section bg-light">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ຄຳຮັບຮອງ</div>
      <h2 class="section-title">ລູກຄ້າເວົ້າກ່ຽວກັບເຮົາ</h2>
    </div>
    <div class="testi-grid">
      <?php foreach($testimonials as $t): ?>
        <div class="testi-card">
          <div class="quote-icon"><i class="fa-solid fa-quote-right"></i></div>
          <div class="stars"><?php for($i=0;$i<$t['rating'];$i++)echo '<i class="fa-solid fa-star"></i>'; ?></div>
          <p>"<?= e($t['content']) ?>"</p>
          <div class="testi-author">
            <div class="avatar"><i class="fa-solid fa-user"></i></div>
            <div><strong><?= e($t['name']) ?></strong><span><?= e($t['position']) ?></span></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- News -->
<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ຂ່າວສານ</div>
      <h2 class="section-title">ຂ່າວລ່າສຸດ</h2>
    </div>
    <div class="news-grid">
      <?php foreach($news as $n): ?>
        <article class="news-card">
          <div class="news-img" style="background-image: url('<?= $n['image']?upload_url($n['image']):asset('images/news-placeholder.svg') ?>')">
            <div class="news-date"><span class="d"><?= date('d', strtotime($n['created_at'])) ?></span><span class="m"><?= date('M', strtotime($n['created_at'])) ?></span></div>
          </div>
          <div class="news-body">
            <div class="news-meta"><i class="fa-solid fa-user"></i> <?= e($n['author']) ?> · <i class="fa-solid fa-eye"></i> <?= (int)$n['views'] ?></div>
            <h3><a href="<?= url('?page=news-detail&id='.$n['id']) ?>"><?= e($n['title']) ?></a></h3>
            <p><?= e(truncate($n['excerpt'], 100)) ?></p>
            <a href="<?= url('?page=news-detail&id='.$n['id']) ?>" class="news-link">ອ່ານຕໍ່ <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Partners -->
<section class="section partners bg-light">
  <div class="container">
    <div class="section-header center">
      <div class="section-tag">ຄູ່ຮ່ວມງານ</div>
      <h2 class="section-title">ຄູ່ຮ່ວມທຸລະກິດ</h2>
    </div>
    <div class="partners-grid">
      <?php foreach($partners as $p): ?>
        <div class="partner"><i class="fa-solid fa-handshake"></i><span><?= e($p['name']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container cta-inner">
    <div>
      <h2>ພ້ອມເລີ່ມໂຄງການຂອງທ່ານແລ້ວບໍ?</h2>
      <p>ຕິດຕໍ່ພວກເຮົາເພື່ອຮັບຄຳປຶກສາຟຣີ</p>
    </div>
    <a href="<?= url('?page=contact') ?>" class="btn btn-white btn-lg">ຕິດຕໍ່ດຽວນີ້ <i class="fa-solid fa-phone"></i></a>
  </div>
</section>
