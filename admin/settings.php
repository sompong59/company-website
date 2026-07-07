<?php
$adminTitle = 'ຕັ້ງຄ່າທົ່ວໄປ';
require_once __DIR__ . '/_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare("INSERT INTO settings (key,value) VALUES (?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value");
    foreach ($_POST as $k => $v) {
        if ($k === 'csrf') continue;
        $stmt->execute([$k, $v]);
    }
    flash('ບັນທຶກແລ້ວ');
    header('Location: settings.php'); exit;
}

$fields = [
    'ຂໍ້ມູນທົ່ວໄປ' => [
        'site_name' => ['ຊື່ບໍລິສັດ (ລາວ)', 'text'],
        'site_name_en' => ['ຊື່ບໍລິສັດ (English)', 'text'],
        'site_tagline' => ['ຄຳຂວັນ', 'text'],
        'site_description' => ['ຄຳອະທິບາຍ', 'textarea'],
        'footer_text' => ['ຂໍ້ຄວາມ Footer', 'text'],
    ],
    'ຕິດຕໍ່' => [
        'contact_phone' => ['ໂທລະສັບ', 'text'],
        'contact_email' => ['ອີເມວ', 'email'],
        'contact_address' => ['ທີ່ຢູ່', 'textarea'],
        'facebook' => ['Facebook URL', 'text'],
        'youtube' => ['YouTube URL', 'text'],
        'whatsapp' => ['WhatsApp (ເບີ)', 'text'],
        'map_embed' => ['Google Map Embed (iframe)', 'textarea'],
    ],
    'ກ່ຽວກັບເຮົາ' => [
        'about_short' => ['ຄຳອະທິບາຍສັ້ນ', 'textarea'],
        'about_content' => ['ເນື້ອຫາເຕັມ', 'textarea'],
        'vision' => ['ວິໄສທັດ', 'textarea'],
        'mission' => ['ພັນທະກິດ', 'textarea'],
    ],
    'ສະຖິຕິ' => [
        'stats_projects' => ['ໂຄງການສຳເລັດ', 'number'],
        'stats_clients' => ['ຈຳນວນລູກຄ້າ', 'number'],
        'stats_engineers' => ['ວິສະວະກອນ', 'number'],
        'stats_years' => ['ປີປະສົບການ', 'number'],
    ],
    'ສີສັນ' => [
        'primary_color' => ['ສີຫຼັກ', 'color'],
        'secondary_color' => ['ສີຮອງ', 'color'],
    ],
];
?>
<form method="post" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<div class="tabs">
<?php $i=0; foreach($fields as $group => $flds): ?>
  <button type="button" class="tab <?= $i===0?'active':'' ?>" data-tab="tab<?= $i ?>"><?= e($group) ?></button>
<?php $i++; endforeach; ?>
</div>
<?php $i=0; foreach($fields as $group => $flds): ?>
<div class="tab-body <?= $i===0?'active':'' ?>" id="tab<?= $i ?>">
  <div class="form-grid">
  <?php foreach($flds as $k => $meta): ?>
    <div class="form-group <?= $meta[1]==='textarea'?'full':'' ?>">
      <label><?= e($meta[0]) ?></label>
      <?php if($meta[1]==='textarea'): ?>
        <textarea name="<?= e($k) ?>" rows="4"><?= e(setting($k)) ?></textarea>
      <?php else: ?>
        <input type="<?= e($meta[1]) ?>" name="<?= e($k) ?>" value="<?= e(setting($k)) ?>">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php $i++; endforeach; ?>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກທັງໝົດ</button>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
