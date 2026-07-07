<?php
$sent = false; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!$name || !$message) $err = 'ກະລຸນາຕື່ມຊື່ ແລະ ຂໍ້ຄວາມ';
    else {
        db()->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)")
            ->execute([$name,$email,$phone,$subject,$message]);
        $sent = true;
    }
}
?>

<section class="page-hero" style="background-image: linear-gradient(rgba(26,61,92,0.85), rgba(26,61,92,0.85)), url('<?= asset('images/hero-bg.svg') ?>');">
  <div class="container">
    <h1>ຕິດຕໍ່ພວກເຮົາ</h1>
    <div class="breadcrumb"><a href="<?= url() ?>">ໜ້າຫຼັກ</a> <i class="fa-solid fa-chevron-right"></i> ຕິດຕໍ່</div>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-info">
      <div class="ci-card"><div class="ci-icon"><i class="fa-solid fa-location-dot"></i></div><h4>ທີ່ຢູ່</h4><p><?= e(setting('contact_address')) ?></p></div>
      <div class="ci-card"><div class="ci-icon"><i class="fa-solid fa-phone"></i></div><h4>ໂທລະສັບ</h4><p><?= e(setting('contact_phone')) ?></p></div>
      <div class="ci-card"><div class="ci-icon"><i class="fa-solid fa-envelope"></i></div><h4>ອີເມວ</h4><p><?= e(setting('contact_email')) ?></p></div>
      <div class="ci-card"><div class="ci-icon"><i class="fa-solid fa-clock"></i></div><h4>ເປີດບໍລິການ</h4><p>ຈັນ - ເສົາ: 08:00 - 17:00</p></div>
    </div>
    <div class="contact-form">
      <h2>ສົ່ງຂໍ້ຄວາມຫາເຮົາ</h2>
      <p>ພວກເຮົາຈະຕິດຕໍ່ກັບໄປພາຍໃນ 24 ຊົ່ວໂມງ</p>
      <?php if($sent): ?><div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> ຂໍ້ຄວາມໄດ້ຖືກສົ່ງແລ້ວ ຂໍຂອບໃຈ!</div><?php endif; ?>
      <?php if($err): ?><div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($err) ?></div><?php endif; ?>
      <form method="post">
        <div class="form-row">
          <div class="form-group"><label>ຊື່ຂອງທ່ານ *</label><input type="text" name="name" required></div>
          <div class="form-group"><label>ອີເມວ</label><input type="email" name="email"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>ໂທລະສັບ</label><input type="text" name="phone"></div>
          <div class="form-group"><label>ຫົວຂໍ້</label><input type="text" name="subject"></div>
        </div>
        <div class="form-group"><label>ຂໍ້ຄວາມ *</label><textarea name="message" rows="6" required></textarea></div>
        <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-paper-plane"></i> ສົ່ງຂໍ້ຄວາມ</button>
      </form>
    </div>
  </div>
  <div class="container map-wrap"><?= setting('map_embed') ?></div>
</section>
