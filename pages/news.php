<?php $news = db()->query("SELECT * FROM news WHERE published=1 ORDER BY created_at DESC")->fetchAll(); ?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1>ຂ່າວສານ ແລະ ບົດຄວາມ</h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> ຂ່າວສານ</div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="news-grid">
      <?php foreach($news as $n): ?>
        <article class="news-card">
          <div class="news-img" style="background-image: url('<?= $n['image']?upload_url($n['image']):asset('images/news-placeholder.svg') ?>')">
            <div class="news-date"><span class="d"><?= date('d', strtotime($n['created_at'])) ?></span><span class="m"><?= date('M', strtotime($n['created_at'])) ?></span></div>
          </div>
          <div class="news-body">
            <div class="news-meta"><i class="fa-solid fa-user"></i> <?= e($n['author']) ?> · <i class="fa-solid fa-eye"></i> <?= (int)$n['views'] ?></div>
            <h3><a href="<?= url('?page=news-detail&id='.$n['id']) ?>"><?= e($n['title']) ?></a></h3>
            <p><?= e(truncate($n['excerpt'], 120)) ?></p>
            <a href="<?= url('?page=news-detail&id='.$n['id']) ?>" class="news-link">ອ່ານຕໍ່ <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
