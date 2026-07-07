<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM news WHERE id = ? AND published=1");
$stmt->execute([$id]);
$n = $stmt->fetch();
if (!$n) { echo '<div class="container section"><h2>ບໍ່ພົບຂ່າວ</h2></div>'; return; }
db()->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$id]);
$recent = db()->query("SELECT * FROM news WHERE published=1 AND id != $id ORDER BY created_at DESC LIMIT 4")->fetchAll();
?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= $n['image']?upload_url($n['image']):asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1><?= e($n['title']) ?></h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> <a href="<?= url('?page=news') ?>">ຂ່າວສານ</a></div>
  </div>
</section>

<section class="section">
  <div class="container news-detail-wrap">
    <article class="news-detail">
      <div class="news-meta lg"><i class="fa-solid fa-calendar"></i> <?= lao_date($n['created_at']) ?> · <i class="fa-solid fa-user"></i> <?= e($n['author']) ?> · <i class="fa-solid fa-eye"></i> <?= (int)$n['views'] ?></div>
      <div class="content"><?= nl2br(e($n['content'])) ?></div>
      <div class="share">
        <span>ແບ່ງປັນ:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(BASE_URL.'/?page=news-detail&id='.$id) ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="https://wa.me/?text=<?= urlencode($n['title']) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </article>
    <aside class="sidebar">
      <div class="sidebar-box">
        <h3>ຂ່າວອື່ນໆ</h3>
        <?php foreach($recent as $r): ?>
          <a href="<?= url('?page=news-detail&id='.$r['id']) ?>" class="recent-item">
            <div class="ri-img" style="background-image: url('<?= $r['image']?upload_url($r['image']):asset('images/news-placeholder.svg') ?>')"></div>
            <div class="ri-body">
              <h5><?= e(truncate($r['title'], 60)) ?></h5>
              <small><?= lao_date($r['created_at']) ?></small>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</section>
