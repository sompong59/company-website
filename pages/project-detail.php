<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { echo '<div class="container section"><h2>ບໍ່ພົບໂຄງການ</h2></div>'; return; }
$related = db()->prepare("SELECT * FROM projects WHERE category = ? AND id != ? LIMIT 3");
$related->execute([$p['category'], $p['id']]);
$related = $related->fetchAll();
?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= $p['image']?upload_url($p['image']):asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1><?= e($p['title']) ?></h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> <a href="<?= url('?page=projects') ?>">ໂຄງການ</a> <i class="fa-solid fa-chevron-right"></i> <?= e($p['title']) ?></div>
  </div>
</section>

<section class="section">
  <div class="container project-detail">
    <div class="pd-main">
      <div class="pd-img" style="background-image: url('<?= $p['image']?upload_url($p['image']):asset('images/project-placeholder.svg') ?>')"></div>
      <h2><?= e($p['title']) ?></h2>
      <p class="lead"><?= nl2br(e($p['description'])) ?></p>
    </div>
    <aside class="pd-side">
      <div class="info-box">
        <h3>ຂໍ້ມູນໂຄງການ</h3>
        <ul>
          <li><i class="fa-solid fa-tags"></i> <span>ໝວດ:</span> <strong><?= e($p['category']) ?></strong></li>
          <li><i class="fa-solid fa-location-dot"></i> <span>ສະຖານທີ່:</span> <strong><?= e($p['location']) ?></strong></li>
          <li><i class="fa-solid fa-user"></i> <span>ລູກຄ້າ:</span> <strong><?= e($p['client']) ?></strong></li>
          <li><i class="fa-solid fa-calendar"></i> <span>ປີ:</span> <strong><?= e($p['year']) ?></strong></li>
          <li><i class="fa-solid fa-flag"></i> <span>ສະຖານະ:</span> <strong><?= $p['status']==='completed'?'ສຳເລັດ':'ກຳລັງດຳເນີນ' ?></strong></li>
        </ul>
      </div>
    </aside>
  </div>
  <?php if($related): ?>
  <div class="container">
    <h3 class="mt-3">ໂຄງການທີ່ກ່ຽວຂ້ອງ</h3>
    <div class="projects-grid">
      <?php foreach($related as $r): ?>
        <div class="project-card">
          <div class="project-img" style="background-image: url('<?= $r['image']?upload_url($r['image']):asset('images/project-placeholder.svg') ?>')">
            <div class="project-overlay"><a href="<?= url('?page=project-detail&id='.$r['id']) ?>" class="project-link"><i class="fa-solid fa-arrow-right"></i></a></div>
            <span class="project-badge"><?= e($r['category']) ?></span>
          </div>
          <div class="project-info"><h3><?= e($r['title']) ?></h3></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>
