<?php $p = db()->query("SELECT * FROM pages WHERE slug='privacy'")->fetch(); ?>
<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container"><h1><?= e($p['title']??'ນະໂຍບາຍ') ?></h1></div>
</section>
<section class="section"><div class="container static-content"><?= $p['content'] ?? '' ?></div></section>
