<?php
$cat = $_GET['cat'] ?? '';
if ($cat) {
    $stmt = db()->prepare("SELECT * FROM projects WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$cat]);
} else {
    $stmt = db()->query("SELECT * FROM projects ORDER BY created_at DESC");
}
$projects = $stmt->fetchAll();
$cats = db()->query("SELECT DISTINCT category FROM projects WHERE category != ''")->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1>ໂຄງການຂອງເຮົາ</h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> ໂຄງການ</div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <a href="<?= url('?page=projects') ?>" class="filter-btn <?= !$cat?'active':'' ?>">ທັງໝົດ</a>
      <?php foreach($cats as $c): ?>
        <a href="<?= url('?page=projects&cat='.urlencode($c)) ?>" class="filter-btn <?= $cat===$c?'active':'' ?>"><?= e($c) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="projects-grid">
      <?php foreach($projects as $p): ?>
        <div class="project-card">
          <div class="project-img" style="background-image: url('<?= $p['image']?upload_url($p['image']):asset('images/project-placeholder.svg') ?>')">
            <div class="project-overlay">
              <a href="<?= url('?page=project-detail&id='.$p['id']) ?>" class="project-link"><i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <span class="project-badge"><?= e($p['category']) ?></span>
            <?php if($p['status']==='in-progress'): ?><span class="status-badge">ກຳລັງດຳເນີນ</span><?php endif; ?>
          </div>
          <div class="project-info">
            <div class="project-meta"><i class="fa-solid fa-location-dot"></i> <?= e($p['location']) ?> · <?= e($p['year']) ?></div>
            <h3><a href="<?= url('?page=project-detail&id='.$p['id']) ?>"><?= e($p['title']) ?></a></h3>
            <p><?= e(truncate($p['description'], 100)) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if(empty($projects)): ?><div class="empty"><i class="fa-solid fa-folder-open"></i><p>ຍັງບໍ່ມີໂຄງການໃນໝວດນີ້</p></div><?php endif; ?>
  </div>
</section>
