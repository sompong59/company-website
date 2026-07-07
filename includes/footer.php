</main>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-brand">
          <i class="fa-solid fa-helmet-safety"></i>
          <span><?= e(setting('site_name')) ?></span>
        </div>
        <p><?= e(setting('site_description')) ?></p>
        <div class="footer-social">
          <?php if(setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
          <?php if(setting('youtube')): ?><a href="<?= e(setting('youtube')) ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
          <?php if(setting('whatsapp')): ?><a href="https://wa.me/<?= e(setting('whatsapp')) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4>ລິ້ງລັດ</h4>
        <ul>
          <li><a href="<?= url() ?>"><i class="fa-solid fa-chevron-right"></i> ໜ້າຫຼັກ</a></li>
          <li><a href="<?= url('?page=about') ?>"><i class="fa-solid fa-chevron-right"></i> ກ່ຽວກັບເຮົາ</a></li>
          <li><a href="<?= url('?page=services') ?>"><i class="fa-solid fa-chevron-right"></i> ບໍລິການ</a></li>
          <li><a href="<?= url('?page=projects') ?>"><i class="fa-solid fa-chevron-right"></i> ໂຄງການ</a></li>
          <li><a href="<?= url('?page=news') ?>"><i class="fa-solid fa-chevron-right"></i> ຂ່າວສານ</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>ບໍລິການ</h4>
        <ul>
          <?php foreach(db()->query("SELECT title FROM services WHERE active=1 ORDER BY sort_order LIMIT 5") as $s): ?>
            <li><a href="<?= url('?page=services') ?>"><i class="fa-solid fa-chevron-right"></i> <?= e($s['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4>ຕິດຕໍ່ພວກເຮົາ</h4>
        <ul class="contact-list">
          <li><i class="fa-solid fa-location-dot"></i> <?= e(setting('contact_address')) ?></li>
          <li><i class="fa-solid fa-phone"></i> <?= e(setting('contact_phone')) ?></li>
          <li><i class="fa-solid fa-envelope"></i> <?= e(setting('contact_email')) ?></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p><?= e(setting('footer_text')) ?></p>
      <div class="footer-links">
        <a href="<?= url('?page=privacy') ?>">ນະໂຍບາຍຄວາມເປັນສ່ວນຕົວ</a>
        <a href="<?= url('?page=terms') ?>">ຂໍ້ກຳນົດ</a>
      </div>
    </div>
  </div>
</footer>

<a href="#top" class="back-top" id="backTop"><i class="fa-solid fa-chevron-up"></i></a>

<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
